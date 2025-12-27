<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Model3D;
use Carbon\Carbon;

class TimeoutStaleConversions extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'conversions:timeout {--minutes=10 : Timeout after this many minutes}';

    /**
     * The console command description.
     */
    protected $description = 'Mark stale conversions as failed after timeout';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $minutes = $this->option('minutes');
        $cutoff = Carbon::now()->subMinutes($minutes);

        $staleModels = Model3D::whereIn('conversion_status', ['pending', 'processing'])
            ->where('updated_at', '<', $cutoff)
            ->get();

        $count = $staleModels->count();

        if ($count === 0) {
            $this->info('No stale conversions found.');
            return 0;
        }

        foreach ($staleModels as $model) {
            $model->conversion_status = 'failed';
            $model->save();
            $this->line("Marked model #{$model->id} ({$model->name}) as failed - was pending since {$model->updated_at}");
        }

        $this->info("Marked {$count} stale conversion(s) as failed.");
        return 0;
    }
}
