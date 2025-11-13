<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ParkingLocation;
use App\Models\ParkingSpot;

class ParkingLocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Grand Indonesia Shopping Town',
                'address' => 'Jl. MH Thamrin No.1, Menteng, Jakarta Pusat',
                'city' => 'Jakarta',
                'total_spots' => 150,
                'available_spots' => 85,
                'price_per_hour' => 8000,
                'latitude' => -6.1951,
                'longitude' => 106.8231,
                'image_url' => '/images/Grand_Indonesia.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Plaza Senayan',
                'address' => 'Jl. Asia Afrika No.8, Gelora, Jakarta Pusat',
                'city' => 'Jakarta',
                'total_spots' => 120,
                'available_spots' => 45,
                'price_per_hour' => 7000,
                'latitude' => -6.2253,
                'longitude' => 106.7994,
                'image_url' => '/images/plaza_senayan.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Pacific Place Mall',
                'address' => 'Jl. Jend. Sudirman Kav. 52-53, SCBD, Jakarta Selatan',
                'city' => 'Jakarta',
                'total_spots' => 100,
                'available_spots' => 32,
                'price_per_hour' => 9000,
                'latitude' => -6.2253,
                'longitude' => 106.8092,
                'image_url' => '/images/pacific-place.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Tunjungan Plaza',
                'address' => 'Jl. Basuki Rahmat No.8-12, Embong Kaliasin, Surabaya',
                'city' => 'Surabaya',
                'total_spots' => 140,
                'available_spots' => 67,
                'price_per_hour' => 5000,
                'latitude' => -7.2630,
                'longitude' => 112.7374,
                'image_url' => '/images/tunjungan_plaza.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Pakuwon Mall',
                'address' => 'Jl. Puncak Indah Lontar No.2, Babakan, Surabaya',
                'city' => 'Surabaya',
                'total_spots' => 160,
                'available_spots' => 92,
                'price_per_hour' => 6000,
                'latitude' => -7.2889,
                'longitude' => 112.6738,
                'image_url' => '/images/pakuwon_mall.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Paris Van Java Mall',
                'address' => 'Jl. Sukajadi No.137-139, Cipedes, Bandung',
                'city' => 'Bandung',
                'total_spots' => 130,
                'available_spots' => 58,
                'price_per_hour' => 6000,
                'latitude' => -6.8934,
                'longitude' => 107.5982,
                'image_url' => '/images/pvj.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Trans Studio Mall Bandung',
                'address' => 'Jl. Gatot Subroto No.289, Cibangkong, Bandung',
                'city' => 'Bandung',
                'total_spots' => 180,
                'available_spots' => 105,
                'price_per_hour' => 7000,
                'latitude' => -6.9277,
                'longitude' => 107.6371,
                'image_url' => '/images/tsm_bandung.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Living World Alam Sutera',
                'address' => 'Jl. Alam Sutera Boulevard, Pakulonan, Tangerang',
                'city' => 'Tangerang',
                'total_spots' => 110,
                'available_spots' => 48,
                'price_per_hour' => 6000,
                'latitude' => -6.2402,
                'longitude' => 106.6596,
                'image_url' => '/images/living_world.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'AEON Mall BSD City',
                'address' => 'Jl. BSD Grand Boulevard, BSD City, Tangerang',
                'city' => 'Tangerang',
                'total_spots' => 200,
                'available_spots' => 124,
                'price_per_hour' => 5000,
                'latitude' => -6.3021,
                'longitude' => 106.6519,
                'image_url' => '/images/aeon.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Paragon City Mall',
                'address' => 'Jl. Pemuda No.118, Sekayu, Semarang',
                'city' => 'Semarang',
                'total_spots' => 100,
                'available_spots' => 55,
                'price_per_hour' => 5000,
                'latitude' => -6.9825,
                'longitude' => 110.4244,
                'image_url' => '/images/paragon_city_mall.jpg',
                'status' => 'active',
            ],
            [
                'name' => 'Citraland Mall Semarang',
                'address' => 'Jl. Simpang Lima No.1, Mugassari, Semarang',
                'city' => 'Semarang',
                'total_spots' => 90,
                'available_spots' => 42,
                'price_per_hour' => 4000,
                'latitude' => -7.0051,
                'longitude' => 110.4381,
                'image_url' => '/images/ciputra_semarang.jpg',
                'status' => 'active',
            ],
        ];

        foreach ($locations as $locationData) {
            $location = ParkingLocation::create($locationData);
            $this->createParkingSpotsForLocation($location);
        }
    }

    private function createParkingSpotsForLocation($location)
    {
        $zones = [
            'VIP Royal Zone' => 20,
            'Entertainment District' => 25,
            'Shopping Paradise' => 30,
            'Culinary Heaven' => 25,
            'Electric Vehicle Station' => 15,
            'Regular Parking' => 35,
        ];

        $spotNumber = 1;
        $statuses = ['available', 'occupied', 'reserved'];

        foreach ($zones as $zone => $percentage) {
            $spotsCount = ceil($location->total_spots * ($percentage / 100));

            for ($i = 0; $i < $spotsCount; $i++) {
                ParkingSpot::create([
                    'location_id' => $location->id,
                    'spot_number' => $this->generateSpotNumber($zone, $spotNumber),
                    'status' => $statuses[array_rand($statuses)],
                    'zone_type' => $zone,
                ]);

                $spotNumber++;
            }
        }
    }

    private function generateSpotNumber($zone, $number)
    {
        $prefix = match ($zone) {
            'VIP Royal Zone' => 'VIP',
            'Entertainment District' => 'ENT',
            'Shopping Paradise' => 'SHP',
            'Culinary Heaven' => 'CUL',
            'Electric Vehicle Station' => 'EV',
            'Regular Parking' => 'REG',
        };

        return $prefix . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
