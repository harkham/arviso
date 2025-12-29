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

    protected function storageDisk(): string
    {
        return config('filesystems.default');
    }

    /**
     * Check if we're using cloud storage (R2, S3, etc.)
     */
    protected function isCloudStorage(): bool
    {
        return $this->storageDisk() === 'r2' || $this->storageDisk() === 's3';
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

        $usdzFilename = pathinfo($model->file_path, PATHINFO_FILENAME) . '.usdz';
        $storagePath = 'models/' . $usdzFilename;
        $script = $this->scriptsPath . '/convert_to_usdz.py';

        return $this->runConversion($model, $script, $model->file_path, $storagePath, 'usdz');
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

        $glbFilename = pathinfo($model->usdz_path, PATHINFO_FILENAME) . '.glb';
        $storagePath = 'models/' . $glbFilename;
        $script = $this->scriptsPath . '/convert_to_glb.py';

        return $this->runConversion($model, $script, $model->usdz_path, $storagePath, 'glb');
    }

    /**
     * Run the Blender conversion process
     */
    protected function runConversion(
        Model3D $model,
        string $script,
        string $inputStoragePath,
        string $outputStoragePath,
        string $outputType
    ): bool {
        // Check if already cancelled before starting
        $model->refresh();
        if ($model->conversion_status === 'cancelled') {
            Log::info("Conversion for model {$model->id} was cancelled before processing");
            return false;
        }

        $model->update(['conversion_status' => 'processing']);

        $disk = $this->storageDisk();
        $tempInputPath = null;
        $tempOutputPath = null;

        try {
            // Prepare local paths for Blender
            if ($this->isCloudStorage()) {
                // Download file from cloud to temp directory
                $tempDir = sys_get_temp_dir() . '/ar2000_conversions';
                if (!is_dir($tempDir)) {
                    mkdir($tempDir, 0755, true);
                }

                $inputExtension = pathinfo($inputStoragePath, PATHINFO_EXTENSION);
                $outputExtension = $outputType === 'usdz' ? 'usdz' : 'glb';

                $tempInputPath = $tempDir . '/' . uniqid('input_') . '.' . $inputExtension;
                $tempOutputPath = $tempDir . '/' . uniqid('output_') . '.' . $outputExtension;

                // Download input file from cloud storage
                $fileContent = Storage::disk($disk)->get($inputStoragePath);
                if ($fileContent === null) {
                    Log::error("Failed to download input file from storage: {$inputStoragePath}");
                    $model->update(['conversion_status' => 'failed']);
                    return false;
                }
                file_put_contents($tempInputPath, $fileContent);

                $inputPath = $tempInputPath;
                $outputPath = $tempOutputPath;
            } else {
                // Local storage - use direct paths
                $inputPath = Storage::disk($disk)->path($inputStoragePath);
                $outputPath = Storage::disk($disk)->path($outputStoragePath);
            }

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

            // Re-check if cancelled during conversion
            $model->refresh();
            if ($model->conversion_status === 'cancelled') {
                Log::info("Conversion for model {$model->id} was cancelled during processing");
                $this->cleanupTempFiles($tempInputPath, $tempOutputPath);
                return false;
            }

            if ($returnCode === 0 && file_exists($outputPath)) {
                // For cloud storage, upload the converted file
                if ($this->isCloudStorage()) {
                    $outputContent = file_get_contents($outputPath);
                    Storage::disk($disk)->put($outputStoragePath, $outputContent);
                }

                // Update model with new file path
                if ($outputType === 'usdz') {
                    $model->update([
                        'usdz_path' => $outputStoragePath,
                        'conversion_status' => 'completed',
                    ]);
                } else {
                    $model->update([
                        'file_path' => $outputStoragePath,
                        'conversion_status' => 'completed',
                    ]);
                }

                Log::info("Conversion successful for model {$model->id}");
                $this->cleanupTempFiles($tempInputPath, $tempOutputPath);
                return true;
            }

            $model->update(['conversion_status' => 'failed']);
            Log::error("Conversion failed for model {$model->id}: {$outputStr}");
            $this->cleanupTempFiles($tempInputPath, $tempOutputPath);
            return false;

        } catch (\Exception $e) {
            Log::error("Conversion exception for model {$model->id}: " . $e->getMessage());
            $model->update(['conversion_status' => 'failed']);
            $this->cleanupTempFiles($tempInputPath, $tempOutputPath);
            return false;
        }
    }

    /**
     * Cleanup temporary files
     */
    protected function cleanupTempFiles(?string $inputPath, ?string $outputPath): void
    {
        if ($inputPath && file_exists($inputPath)) {
            unlink($inputPath);
        }
        if ($outputPath && file_exists($outputPath)) {
            unlink($outputPath);
        }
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
