<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Cashier\Cashier;

class SubscriptionController extends Controller
{
    /**
     * Get available plans configuration
     */
    public function plans()
    {
        return response()->json(config('plans'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'plan' => 'required|string',
            'interval' => 'sometimes|in:month,year'
        ]);

        $user = $request->user();
        $planId = $request->plan;
        $interval = $request->input('interval', 'month');
        
        $plans = config('plans');

        if (!isset($plans[$planId])) {
            return response()->json(['error' => 'Invalid plan'], 400);
        }

        $planConfig = $plans[$planId];
        // Determine price based on interval
        $price = $interval === 'year' ? ($planConfig['price_yearly'] ?? 0) : $planConfig['price'];
        
        if ($price <= 0) {
             return response()->json(['error' => 'Cannot checkout free plan'], 400);
        }

        try {
            // Ensure customer exists in Stripe
            $stripeCustomer = $user->createOrGetStripeCustomer();

            // Direct Stripe usage to create session with inline price data
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
            
            $session = $stripe->checkout->sessions->create([
                'customer' => $stripeCustomer->id,
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => $planConfig['currency'],
                        'product_data' => [
                            'name' => 'ARVISO ' . ($planId === 'enterprise' ? 'Enterprise' : 'Pro'),
                            'description' => 'Abonnement ' . ($interval === 'year' ? 'Annuel' : 'Mensuel') . ' ' . ucfirst($planId),
                        ],
                        'unit_amount' => $price,
                        'recurring' => ['interval' => $interval],
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'subscription',
                'success_url' => 'http://localhost:3000/dashboard?checkout=success&plan=' . $planId,
                'cancel_url' => 'http://localhost:3000/pricing?checkout=cancelled',
                'customer_update' => [
                    'name' => 'auto',
                    'address' => 'auto',
                ],
                'allow_promotion_codes' => true,
            ]);

            return response()->json(['url' => $session->url]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Verify subscription status and upgrade plan if active.
     */
    public function verify(Request $request)
    {
        $user = $request->user();
        $requestedPlan = $request->input('plan');

        if (!$user->stripe_id) {
            return response()->json(['upgraded' => false, 'message' => 'No Stripe customer']);
        }

        try {
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
            
            // Get active subscriptions for this customer
            $subscriptions = $stripe->subscriptions->all([
                'customer' => $user->stripe_id,
                'status' => 'active',
                'limit' => 1,
            ]);

            if (count($subscriptions->data) > 0) {
                $stripeSubscription = $subscriptions->data[0];
                $amount = $stripeSubscription->items->data[0]->price->unit_amount ?? 0;
                $priceId = $stripeSubscription->items->data[0]->price->id ?? null;

                // Determine plan from amount by checking config
                $newPlan = 'free';
                $plans = config('plans');
                
                // Reverse lookup plan by price (check monthly AND yearly)
                foreach ($plans as $key => $config) {
                    // Check monthly
                    if ($config['price'] > 0 && abs($config['price'] - $amount) < 10) { 
                        $newPlan = $key;
                        break;
                    }
                    // Check yearly
                    if (isset($config['price_yearly']) && $config['price_yearly'] > 0 && abs($config['price_yearly'] - $amount) < 10) {
                        $newPlan = $key;
                        break;
                    }
                }

                // Fallback for logic if we somehow miss the exact amount
                if ($newPlan === 'free' && $amount >= 2900) {
                     // Check specific thresholds
                     if ($amount >= 99000) $newPlan = 'enterprise'; // Yearly Enterprise 990€
                     else if ($amount >= 29000) $newPlan = 'pro'; // Yearly Pro 290€
                     else if ($amount >= 9900) $newPlan = 'enterprise'; // Monthly Enterprise 99€
                     else $newPlan = 'pro'; // Monthly Pro 29€
                }

                $user->update(['plan' => $newPlan]);

                // Sync to local
                $localSubscription = \Laravel\Cashier\Subscription::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'type' => 'default',
                    ],
                    [
                        'stripe_id' => $stripeSubscription->id,
                        'stripe_status' => $stripeSubscription->status,
                        'stripe_price' => $priceId,
                        'quantity' => 1,
                        'trial_ends_at' => $stripeSubscription->trial_end 
                            ? \Carbon\Carbon::createFromTimestamp($stripeSubscription->trial_end) 
                            : null,
                        'ends_at' => $stripeSubscription->cancel_at 
                            ? \Carbon\Carbon::createFromTimestamp($stripeSubscription->cancel_at) 
                            : null,
                    ]
                );

                return response()->json([
                    'upgraded' => true,
                    'plan' => $newPlan,
                    'subscription_id' => $localSubscription->id,
                    'message' => 'Plan upgraded to ' . $newPlan
                ]);
            }

            return response()->json(['upgraded' => false, 'message' => 'No active subscription found']);

        } catch (\Exception $e) {
            return response()->json(['upgraded' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get subscription status and invoices
     */
    public function status(Request $request)
    {
        $user = $request->user();
        $subscription = $user->subscription('default');
        $invoices = [];

        try {
            if ($user->stripe_id) {
                $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
                $stripeInvoices = $stripe->invoices->all([
                    'customer' => $user->stripe_id,
                    'limit' => 10,
                ]);
                
                foreach ($stripeInvoices->data as $invoice) {
                    $invoices[] = [
                        'id' => $invoice->id,
                        'amount' => $invoice->amount_paid,
                        'status' => $invoice->status,
                        'created_at' => date('Y-m-d', $invoice->created),
                        'invoice_url' => $invoice->hosted_invoice_url,
                    ];
                }
            }
        } catch (\Exception $e) {
            // Silent fail for invoices
        }

        return response()->json([
            'subscription' => $subscription ? [
                'stripe_id' => $subscription->stripe_id,
                'stripe_status' => $subscription->stripe_status,
                'ends_at' => $subscription->ends_at,
                'created_at' => $subscription->created_at,
            ] : null,
            'invoices' => $invoices,
            'plan' => $user->plan,
        ]);
    }

    /**
     * Cancel subscription
     */
    public function cancel(Request $request)
    {
        $user = $request->user();
        $subscription = $user->subscription('default');

        if (!$subscription || !$subscription->active()) {
            return response()->json(['error' => 'No active subscription found'], 400);
        }

        try {
            $subscription->cancel();
            
            // Refresh to get updated ends_at
            $subscription->refresh();
            
            return response()->json([
                'message' => 'Subscription cancelled. Access until end of billing period.',
                'ends_at' => $subscription->ends_at,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Resume cancelled subscription
     */
    public function resume(Request $request)
    {
        $user = $request->user();
        $subscription = $user->subscription('default');

        if (!$subscription || !$subscription->onGracePeriod()) {
            return response()->json(['error' => 'No subscription to resume'], 400);
        }

        try {
            $subscription->resume();
            
            return response()->json([
                'message' => 'Subscription resumed',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
