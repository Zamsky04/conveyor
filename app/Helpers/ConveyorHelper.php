<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;


class ConveyorHelper
{
    /**
     * Upload and optimize conveyor image
     */
    public static function uploadImage(UploadedFile $file): string
    {
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $slug = Str::slug($originalName);
        $filename = $slug . '-' . Str::random(6) . '.' . $extension;

        $path = 'conveyors/' . $filename;

        // Pastikan folder conveyors ada
        if (!Storage::disk('public')->exists('conveyors')) {
            Storage::disk('public')->makeDirectory('conveyors');
        }

        // Resize dan simpan
        $manager = new ImageManager(new GdDriver());
        $image = $manager->read($file->getPathname());

        if ($image->width() > 1200) {
            $image->resize(1200);
        }

        Storage::disk('public')->put($path, (string) $image->encode());

        return $path; // path relatif
    }

    public static function deleteImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Get conveyor type display name
     */
    public static function getTypeDisplayName(string $type): string
    {
        $types = [
            'belt' => 'Conveyor Belt',
            'chain' => 'Conveyor Chain',
            'table_top' => 'Table Top Chain Conveyor',
            'sushi_chain' => 'Sushi Chain Conveyor',
            'heavy_duty' => 'Heavy Duty Conveyor',
            'curve' => 'Curve Conveyor',
            'wiremesh' => 'Wiremesh Conveyor',
            'modular' => 'Modular Conveyor',
            'vertical' => 'Vertical Conveyor',
            'bandara' => 'Bandara Conveyor',
            'transfer' => 'Transfer Conveyor',
            'metal_detector' => 'Metal Detector Conveyor',
            'tambang' => 'Tambang Conveyor',
            'batu_bara' => 'Batu Bara Conveyor',
            'semen' => 'Semen Conveyor',
            'tanah' => 'Conveyor Tanah',
            'pasir' => 'Conveyor Pasir'
        ];

        return $types[$type] ?? ucfirst(str_replace('_', ' ', $type));
    }

    /**
     * Get status badge class
     */
    public static function getStatusBadgeClass(string $status): string
    {
        return match($status) {
            'active' => 'badge-success',
            'inactive' => 'badge-secondary',
            'maintenance' => 'badge-warning',
            default => 'badge-secondary'
        };
    }

    /**
     * Get status display name
     */
    public static function getStatusDisplayName(string $status): string
    {
        return match($status) {
            'active' => 'Aktif',
            'inactive' => 'Tidak Aktif',
            'maintenance' => 'Maintenance',
            default => 'Unknown'
        };
    }

    /**
     * Format currency (IDR)
     */
    public static function formatCurrency(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }


    /**
     * Generate conveyor code
     */
    public static function generateConveyorCode(string $type, string $location): string
    {
        $typeCode = strtoupper(substr($type, 0, 3));
        $locationCode = strtoupper(substr(str_replace(' ', '', $location), 0, 3));
        $randomCode = strtoupper(Str::random(4));

        return $typeCode . '-' . $locationCode . '-' . $randomCode;
    }

    /**
     * Calculate maintenance due date
     */
    public static function calculateMaintenanceDue(?string $lastMaintenance, int $intervalMonths = 6): ?string
    {
        if (!$lastMaintenance) {
            return null;
        }

        $date = \Carbon\Carbon::parse($lastMaintenance);
        return $date->addMonths($intervalMonths)->format('Y-m-d');
    }

    /**
     * Check if maintenance is overdue
     */
    public static function isMaintenanceOverdue(?string $lastMaintenance, int $intervalMonths = 6): bool
    {
        if (!$lastMaintenance) {
            return false;
        }

        $dueDate = self::calculateMaintenanceDue($lastMaintenance, $intervalMonths);
        return $dueDate && \Carbon\Carbon::parse($dueDate)->isPast();
    }

    /**
     * Get conveyor statistics
     */
    public static function getStatistics(): array
    {
        $model = \App\Models\Conveyor::class;

        return [
            'total' => $model::count(),
            'active' => $model::where('status', 'active')->count(),
            'inactive' => $model::where('status', 'inactive')->count(),
            'maintenance' => $model::where('status', 'maintenance')->count(),
            'maintenance_due' => $model::whereNotNull('last_maintenance')
                ->get()
                ->filter(function($conveyor) {
                    return self::isMaintenanceOverdue($conveyor->last_maintenance);
                })
                ->count(),
            'by_type' => $model::selectRaw('type, count(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type')
                ->toArray(),
            'by_location' => $model::selectRaw('location, count(*) as count')
                ->groupBy('location')
                ->orderByDesc('count')
                ->limit(10)
                ->pluck('count', 'location')
                ->toArray()
        ];
    }

    /**
     * Export data to CSV
     */
    public static function exportToCsv($conveyors): string
    {
        $filename = 'conveyors_' . date('Y-m-d_H-i-s') . '.csv';
        $filepath = storage_path('app/exports/' . $filename);

        // Create directory if not exists
        if (!file_exists(dirname($filepath))) {
            mkdir(dirname($filepath), 0755, true);
        }

        $file = fopen($filepath, 'w');

        // Add BOM for UTF-8
        fwrite($file, "\xEF\xBB\xBF");

        // Header
        fputcsv($file, [
            'ID',
            'Nama',
            'Jenis',
            'Lokasi',
            'Deskripsi',
            'Panjang (m)',
            'Lebar (m)',
            'Kecepatan (m/s)',
            'Kapasitas (kg)',
            'Material',
            'Status',
            'Tanggal Instalasi',
            'Maintenance Terakhir',
            'Dibuat'
        ]);

        // Data
        foreach ($conveyors as $conveyor) {
            fputcsv($file, [
                $conveyor->id,
                $conveyor->name,
                self::getTypeDisplayName($conveyor->type),
                $conveyor->location,
                $conveyor->description,
                $conveyor->length,
                $conveyor->width,
                $conveyor->speed,
                $conveyor->capacity,
                $conveyor->material,
                self::getStatusDisplayName($conveyor->status),
                $conveyor->installation_date?->format('Y-m-d'),
                $conveyor->last_maintenance?->format('Y-m-d'),
                $conveyor->created_at->format('Y-m-d H:i:s')
            ]);
        }

        fclose($file);

        return $filepath;
    }


    /**
     * Validate conveyor specifications
     */
    public static function validateSpecifications(array $specifications): array
    {
        $validKeys = [
            'motor_power',
            'belt_material',
            'frame_material',
            'drive_type',
            'bearing_type',
            'protection_class',
            'operating_temperature',
            'noise_level',
            'power_consumption',
            'maintenance_interval',
            'warranty_period',
            'manufacturer',
            'model_number',
            'serial_number'
        ];

        $validated = [];
        foreach ($specifications as $key => $value) {
            if (in_array($key, $validKeys) && !empty($value)) {
                $validated[$key] = $value;
            }
        }

        return $validated;
    }

    /**
     * Get default specifications template
     */
    public static function getSpecificationsTemplate(): array
    {
        return [
            'motor_power' => '',
            'belt_material' => '',
            'frame_material' => '',
            'drive_type' => '',
            'bearing_type' => '',
            'protection_class' => '',
            'operating_temperature' => '',
            'noise_level' => '',
            'power_consumption' => '',
            'maintenance_interval' => '',
            'warranty_period' => '',
            'manufacturer' => '',
            'model_number' => '',
            'serial_number' => ''
        ];
    }
}
