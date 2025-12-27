<?php

namespace App\Services;

use App\Models\Model3D;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ModelConversionService
{
    protected string $scriptsPath;
    protected string $blenderPath = 'blender';

    public function __construct()
    {
        $this->scriptsPath = base_path('scripts');
    }

    /**
     * Convert GLB to USDZ
     */
    public function convertToUsdz(Model3D $model): bool
    {
        if (!$model->file_path) {
            Log::error("Model {$model->id} has no GLB file");
            return false;
        }

        $glbPath = Storage::disk('public')->path($model->file_path);
        $usdzFilename = pathinfo($model->file_path, PATHINFO_FILENAME) . '.usdz';
        $usdzPath = Storage::disk('public')->path('models/' . $usdzFilename);

        $script = $this->scriptsPath . '/convert_to_usdz.py';

        return $this->runConversion($model, $script, $glbPath, $usdzPath, 'models/' . $usdzFilename, 'usdz');
    }

    /**
     * Convert USDZ to GLB
     */
    public function convertToGlb(Model3D $model): bool
    {
        if (!$model->usdz_path) {
            Log::error("Model {$model->id} has no USDZ file");
            return false;
        }

        $usdzPath = Storage::disk('public')->path($model->usdz_path);
        $glbFilename = pathinfo($model->usdz_path, PATHINFO_FILENAME) . '.glb';
        $glbPath = Storage::disk('public')->path('models/' . $glbFilename);

        $script = $this->scriptsPath . '/convert_to_glb.py';

        return $this->runConversion($model, $script, $usdzPath, $glbPath, 'models/' . $glbFilename, 'glb');
    }

    /**
     * Run the Blender conversion process
     */
    protected function runConversion(
        Model3D $model,
        string $script,
        string $inputPath,
        string $outputPath,
        string $storagePath,
        string $outputType
    ): bool {
        // Check if already cancelled before starting
        $model->refresh();
        if ($model->conversion_status === 'cancelled') {
            Log::info("Conversion for model {$model->id} was cancelled before processing");
            return false;
        }

        $model->update(['conversion_status' => 'processing']);

        $command = sprintf(
            '%s --background --python %s -- %s %s 2>&1',
            escapeshellcmd($this->blenderPath),
            escapeshellarg($script),
            escapeshellarg($inputPath),
            escapeshellarg($outputPath)
        );

        Log::info("Running conversion: {$command}");

        exec($command, $output, $returnCode);

        $outputStr = implode("\n", $output);
        Log::info("Blender output: {$outputStr}");

        // Re-check if cancelled during conversion (don't overwrite cancelled status)
        $model->refresh();
        if ($model->conversion_status === 'cancelled') {
            Log::info("Conversion for model {$model->id} was cancelled during processing");
            // Clean up the output file if it was created
            if (file_exists($outputPath)) {
                unlink($outputPath);
            }
            return false;
        }

        if ($returnCode === 0 && file_exists($outputPath)) {
            // Update model with new file path
            if ($outputType === 'usdz') {
                $model->update([
                    'usdz_path' => $storagePath,
                    'conversion_status' => 'completed',
                ]);
            } else {
                $model->update([
                    'file_path' => $storagePath,
                    'conversion_status' => 'completed',
                ]);
            }
            
            Log::info("Conversion successful for model {$model->id}");
            return true;
        }

        $model->update(['conversion_status' => 'failed']);
        Log::error("Conversion failed for model {$model->id}: {$outputStr}");
        return false;
    }

    /**
     * Check if Blender is available
     */
    public function isBlenderAvailable(): bool
    {
        exec('which blender', $output, $returnCode);
        return $returnCode === 0;
    }
}
