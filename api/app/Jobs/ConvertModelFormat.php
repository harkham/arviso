<?php

namespace App\Jobs;

use App\Models\Model3D;
use App\Services\ModelConversionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ConvertModelFormat implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public int $timeout = 600; // 10 minutes max

    protected int $modelId;
    protected string $targetFormat;

    /**
     * Create a new job instance.
     *
     * @param int $modelId
     * @param string $targetFormat 'glb' or 'usdz'
     */
    public function __construct(int $modelId, string $targetFormat)
    {
        $this->modelId = $modelId;
        $this->targetFormat = $targetFormat;
    }

    /**
     * Execute the job.
     */
    public function handle(ModelConversionService $conversionService): void
    {
        $model = Model3D::find($this->modelId);
        
        if (!$model) {
            Log::error("Model {$this->modelId} not found for conversion");
            return;
        }

        // Check if conversion was cancelled before starting
        if ($model->conversion_status === 'cancelled') {
            Log::info("Conversion for model {$this->modelId} was cancelled, skipping");
            return;
        }

        Log::info("Starting Blender conversion for model {$this->modelId} to {$this->targetFormat}");

        $success = match ($this->targetFormat) {
            'usdz' => $conversionService->convertToUsdz($model),
            'glb' => $conversionService->convertToGlb($model),
            default => false,
        };

        if ($success) {
            Log::info("Conversion completed for model {$this->modelId}");
        } else {
            Log::error("Conversion failed for model {$this->modelId}");
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        $model = Model3D::find($this->modelId);
        if ($model) {
            $model->update(['conversion_status' => 'failed']);
        }
        
        Log::error("Conversion job failed for model {$this->modelId}: " . $exception->getMessage());
    }
}
