<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Laravel\Cashier\Http\Controllers\WebhookController as CashierController;

class StripeWebhookController extends CashierController
{
    /**
     * Handle customer subscription created.
     * Upgrades user plan based on the subscription price.
     */
    public function handleCustomerSubscriptionCreated($payload)
    {
        $this->upgradePlanFromPayload($payload);
        return parent::handleCustomerSubscriptionCreated($payload);
    }

    /**
     * Handle customer subscription updated.
     */
    public function handleCustomerSubscriptionUpdated($payload)
    {
        $this->upgradePlanFromPayload($payload);
        return parent::handleCustomerSubscriptionUpdated($payload);
    }

    /**
     * Handle checkout session completed.
     * This is called when payment is successful.
     */
    public function handleCheckoutSessionCompleted($payload)
    {
        $session = $payload['data']['object'];
        
        // Get plan from metadata or URL
        $plan = $session['metadata']['plan'] ?? null;
        
        if (!$plan && isset($session['success_url'])) {
            // Extract plan from success_url query param
            parse_str(parse_url($session['success_url'], PHP_URL_QUERY), $params);
            $plan = $params['plan'] ?? null;
        }

        if ($plan && in_array($plan, ['pro', 'enterprise'])) {
            $customerId = $session['customer'];
            $user = User::where('stripe_id', $customerId)->first();
            
            if ($user) {
                $user->update(['plan' => $plan]);
                \Log::info("User {$user->id} upgraded to {$plan} via checkout");
            }
        }

        return response('Webhook handled', 200);
    }

    /**
     * Upgrade plan based on subscription amount.
     */
    protected function upgradePlanFromPayload($payload)
    {
        $subscription = $payload['data']['object'];
        $customerId = $subscription['customer'];
        
        $user = User::where('stripe_id', $customerId)->first();
        
        if (!$user) {
            return;
        }

        // Determine plan from amount (in cents)
        $amount = $subscription['items']['data'][0]['price']['unit_amount'] ?? 0;
        
        if ($amount >= 9900) {
            $user->update(['plan' => 'enterprise']);
        } elseif ($amount >= 2900) {
            $user->update(['plan' => 'pro']);
        }

        \Log::info("User {$user->id} plan updated to {$user->plan} via webhook");
    }

    /**
     * Handle subscription deleted (canceled).
     * Downgrade user to free plan and enforce model limits.
     */
    public function handleCustomerSubscriptionDeleted($payload)
    {
        $subscription = $payload['data']['object'];
        $customerId = $subscription['customer'];
        
        $user = User::where('stripe_id', $customerId)->first();
        
        if ($user) {
            $user->update(['plan' => 'free']);
            
            // Enforce public model limit - excess models become private
            $downgraded = $user->enforcePublicModelLimit();
            
            \Log::info("User {$user->id} downgraded to free via subscription deletion. {$downgraded} models set to private.");
        }

        return parent::handleCustomerSubscriptionDeleted($payload);
    }
}
