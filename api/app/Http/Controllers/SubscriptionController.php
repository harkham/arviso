<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Cashier\Cashier;

class SubscriptionController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'plan' => 'required|in:pro,enterprise'
        ]);

        $user = $request->user();
        $plan = $request->plan;

        $amount = match($plan) {
            'pro' => 2900, // 29.00 EUR
            'enterprise' => 9900, // 99.00 EUR
        };

        try {
            // Ensure customer exists in Stripe
            $stripeCustomer = $user->createOrGetStripeCustomer();

            // Direct Stripe usage to create session with inline price data
            // This avoids needing pre-created Price IDs in the dashboard
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
            
            $session = $stripe->checkout->sessions->create([
                'customer' => $stripeCustomer->id,
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => ucfirst($plan) . ' Plan',
                            'description' => 'Abonnement mensuel ARVISO ' . ucfirst($plan),
                        ],
                        'unit_amount' => $amount,
                        'recurring' => ['interval' => 'month'],
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'subscription',
                'success_url' => 'http://localhost:3000/dashboard?checkout=success&plan=' . $plan,
                'cancel_url' => 'http://localhost:3000/pricing?checkout=cancelled',
                'customer_update' => [
                    'name' => 'auto',
                    'address' => 'auto',
                ]
            ]);

            return response()->json(['url' => $session->url]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Verify subscription status and upgrade plan if active.
     * Called after returning from Stripe checkout.
     * Also syncs subscription to local database for Filament display.
     */
    public function verify(Request $request)
    {
        $user = $request->user();
        $plan = $request->input('plan');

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

                // Determine plan from amount
                $newPlan = 'free';
                if ($amount >= 9900) {
                    $newPlan = 'enterprise';
                } elseif ($amount >= 2900) {
                    $newPlan = 'pro';
                }

                // Or use the plan from request if provided
                if ($plan && in_array($plan, ['pro', 'enterprise'])) {
                    $newPlan = $plan;
                }

                $user->update(['plan' => $newPlan]);

                // Sync subscription to local database for Filament display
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
