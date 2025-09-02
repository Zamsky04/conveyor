<?php

namespace Database\Seeders;

use App\Models\Conveyor;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ConveyorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $conveyors = [
            [
                'name' => 'Belt Conveyor Terminal 1A',
                'type' => 'belt',
                'location' => 'Bandara Soekarno-Hatta',
                'description' => 'Conveyor belt utama untuk baggage handling Terminal 1A',
                'length' => 150.50,
                'width' => 0.80,
                'speed' => 2.50,
                'capacity' => 5000.00,
                'material' => 'Rubber Belt',
                'status' => 'active',
                'installation_date' => '2023-01-15',
                'last_maintenance' => '2024-07-15',
                'specifications' => [
                    'motor_power' => '15 kW',
                    'belt_material' => 'Polyurethane',
                    'frame_material' => 'Stainless Steel',
                    'drive_type' => 'Electric Motor',
                    'protection_class' => 'IP65',
                    'manufacturer' => 'Siemens',
                    'model_number' => 'CB-1500-A'
                ]
            ],
            [
                'name' => 'Chain Conveyor Produksi A',
                'type' => 'chain',
                'location' => 'Pabrik Semen Gresik',
                'description' => 'Conveyor rantai untuk transport material semen mentah',
                'length' => 200.00,
                'width' => 1.20,
                'speed' => 1.80,
                'capacity' => 8000.00,
                'material' => 'Steel Chain',
                'status' => 'active',
                'installation_date' => '2022-08-20',
                'last_maintenance' => '2024-06-10',
                'specifications' => [
                    'motor_power' => '25 kW',
                    'frame_material' => 'Carbon Steel',
                    'drive_type' => 'Chain Drive',
                    'operating_temperature' => '-10°C to 80°C',
                    'manufacturer' => 'Schneider Electric',
                    'model_number' => 'CC-2000-B'
                ]
            ],
            [
                'name' => 'Table Top Conveyor Sushi Bar',
                'type' => 'table_top',
                'location' => 'Mall Taman Anggrek',
                'description' => 'Conveyor khusus untuk sushi bar restaurant',
                'length' => 25.00,
                'width' => 0.30,
                'speed' => 0.25,
                'capacity' => 100.00,
                'material' => 'Food Grade Plastic',
                'status' => 'active',
                'installation_date' => '2023-03-10',
                'last_maintenance' => '2024-05-20',
                'specifications' => [
                    'motor_power' => '0.75 kW',
                    'belt_material' => 'Food Grade PVC',
                    'frame_material' => 'Aluminum',
                    'protection_class' => 'IP54',
                    'manufacturer' => 'Omron',
                    'model_number' => 'TTC-250-F'
                ]
            ],
            [
                'name' => 'Heavy Duty Mining Conveyor',
                'type' => 'heavy_duty',
                'location' => 'PT. Freeport Indonesia',
                'description' => 'Conveyor heavy duty untuk transport material tambang',
                'length' => 500.00,
                'width' => 2.00,
                'speed' => 3.50,
                'capacity' => 25000.00,
                'material' => 'Steel Reinforced Belt',
                'status' => 'maintenance',
                'installation_date' => '2021-05-15',
                'last_maintenance' => '2024-01-12',
                'specifications' => [
                    'motor_power' => '100 kW',
                    'belt_material' => 'Steel Cord Reinforced',
                    'frame_material' => 'Heavy Duty Steel',
                    'drive_type' => 'Dual Motor Drive',
                    'operating_temperature' => '-20°C to 60°C',
                    'manufacturer' => 'ABB',
                    'model_number' => 'HDC-5000-M'
                ]
            ],
            [
                'name' => 'Curve Conveyor Warehouse',
                'type' => 'curve',
                'location' => 'Gudang Logistik Jakarta',
                'description' => 'Conveyor lengkung untuk distribusi package',
                'length' => 45.00,
                'width' => 0.60,
                'speed' => 1.50,
                'capacity' => 2000.00,
                'material' => 'Modular Plastic Belt',
                'status' => 'active',
                'installation_date' => '2023-09-05',
                'last_maintenance' => '2024-07-30',
                'specifications' => [
                    'motor_power' => '5.5 kW',
                    'belt_material' => 'Modular Plastic',
                    'frame_material' => 'Painted Steel',
                    'drive_type' => 'Side Drive',
                    'manufacturer' => 'Dorner',
                    'model_number' => 'CRV-450-L'
                ]
            ],
            [
                'name' => 'Wiremesh Cooling Conveyor',
                'type' => 'wiremesh',
                'location' => 'Pabrik Tekstil Bandung',
                'description' => 'Conveyor wiremesh untuk proses pendinginan produk',
                'length' => 80.00,
                'width' => 1.50,
                'speed' => 0.80,
                'capacity' => 1500.00,
                'material' => 'Stainless Steel Wire',
                'status' => 'active',
                'installation_date' => '2022-11-20',
                'last_maintenance' => '2024-04-15',
                'specifications' => [
                    'motor_power' => '7.5 kW',
                    'belt_material' => 'Stainless Steel 316',
                    'frame_material' => 'Stainless Steel',
                    'operating_temperature' => '0°C to 200°C',
                    'manufacturer' => 'Rexnord',
                    'model_number' => 'WMC-800-S'
                ]
            ],
            [
                'name' => 'Modular Belt Airport',
                'type' => 'modular',
                'location' => 'Bandara Ngurah Rai',
                'description' => 'Conveyor modular untuk baggage claim area',
                'length' => 120.00,
                'width' => 0.90,
                'speed' => 2.00,
                'capacity' => 3500.00,
                'material' => 'Modular Plastic',
                'status' => 'active',
                'installation_date' => '2023-06-12',
                'last_maintenance' => '2024-06-25',
                'specifications' => [
                    'motor_power' => '11 kW',
                    'belt_material' => 'Acetal Plastic',
                    'frame_material' => 'Aluminum Profile',
                    'drive_type' => 'End Drive',
                    'manufacturer' => 'Intralox',
                    'model_number' => 'MBC-1200-A'
                ]
            ],
            [
                'name' => 'Vertical Lift Conveyor',
                'type' => 'vertical',
                'location' => 'Warehouse Surabaya',
                'description' => 'Conveyor vertikal untuk angkut barang antar lantai',
                'length' => 15.00,
                'width' => 0.80,
                'speed' => 0.50,
                'capacity' => 1000.00,
                'material' => 'Cleated Belt',
                'status' => 'inactive',
                'installation_date' => '2022-04-08',
                'last_maintenance' => '2024-03-20',
                'specifications' => [
                    'motor_power' => '18.5 kW',
                    'belt_material' => 'PVC with Cleats',
                    'frame_material' => 'Steel Frame',
                    'drive_type' => 'Gearbox Drive',
                    'safety_features' => 'Emergency Stop, Guards',
                    'manufacturer' => 'FlexLink',
                    'model_number' => 'VLC-150-G'
                ]
            ],
            [
                'name' => 'Transfer Conveyor Port',
                'type' => 'transfer',
                'location' => 'Pelabuhan Tanjung Priok',
                'description' => 'Conveyor transfer untuk loading/unloading container',
                'length' => 300.00,
                'width' => 1.80,
                'speed' => 2.80,
                'capacity' => 15000.00,
                'material' => 'Heavy Duty Rubber',
                'status' => 'active',
                'installation_date' => '2021-12-15',
                'last_maintenance' => '2024-02-28',
                'specifications' => [
                    'motor_power' => '75 kW',
                    'belt_material' => 'Textile Reinforced Rubber',
                    'frame_material' => 'Marine Grade Steel',
                    'drive_type' => 'Variable Speed Drive',
                    'protection_class' => 'IP66',
                    'manufacturer' => 'Continental',
                    'model_number' => 'TRC-3000-P'
                ]
            ],
            [
                'name' => 'Metal Detector Integration Line',
                'type' => 'metal_detector',
                'location' => 'Mall Grand Indonesia',
                'description' => 'Conveyor dengan integrasi metal detector untuk security',
                'length' => 30.00,
                'width' => 0.70,
                'speed' => 1.00,
                'capacity' => 800.00,
                'material' => 'Non-Magnetic Belt',
                'status' => 'active',
                'installation_date' => '2023-02-28',
                'last_maintenance' => '2024-08-01',
                'specifications' => [
                    'motor_power' => '3 kW',
                    'belt_material' => 'Non-Magnetic PVC',
                    'frame_material' => 'Non-Magnetic Aluminum',
                    'metal_detector' => 'Integrated Mettler Toledo',
                    'sensitivity' => '0.5mm Steel Ball',
                    'manufacturer' => 'Mettler Toledo',
                    'model_number' => 'MDC-300-S'
                ]
            ]
        ];

        foreach ($conveyors as $conveyorData) {
            Conveyor::create($conveyorData);
        }
    }
}
