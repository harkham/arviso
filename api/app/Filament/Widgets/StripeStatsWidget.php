<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Laravel\Cashier\Subscription;

class StripeStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalSubscribers = Subscription::where('stripe_status', 'active')->count();
        $proSubscribers = User::where('plan', 'pro')->count();
        $enterpriseSubscribers = User::where('plan', 'enterprise')->count();
        
        // Calculate MRR (Monthly Recurring Revenue)
        // Pro = 29€, Enterprise = 99€
        $mrr = ($proSubscribers * 29) + ($enterpriseSubscribers * 99);

        return [
            Stat::make('Abonnés Actifs', $totalSubscribers)
                ->description('Abonnements Stripe actifs')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('success'),
            Stat::make('Clients Pro', $proSubscribers)
                ->description('29€/mois')
                ->descriptionIcon('heroicon-m-star')
                ->color('info'),
            Stat::make('Clients Enterprise', $enterpriseSubscribers)
                ->description('99€/mois')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('warning'),
            Stat::make('MRR', number_format($mrr, 0, ',', ' ') . ' €')
                ->description('Revenus mensuels récurrents')
                ->descriptionIcon('heroicon-m-currency-euro')
                ->color('primary'),
        ];
    }
}
