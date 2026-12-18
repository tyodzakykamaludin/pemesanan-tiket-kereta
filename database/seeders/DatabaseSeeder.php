<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Train;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@railway.test'], [
            'name' => 'Administrator', 'password' => Hash::make('password'), 'role' => 'admin',
        ]);

        foreach ([
            ['name' => 'Alya Pratama', 'email' => 'alya@railway.test'],
            ['name' => 'Bima Saputra', 'email' => 'bima@railway.test'],
        ] as $passenger) {
            User::updateOrCreate(['email' => $passenger['email']], [
                'name' => $passenger['name'], 'password' => Hash::make('password'), 'role' => 'user',
            ]);
        }

        $trains = collect([
            ['code' => 'KA1', 'name' => 'Anggrek', 'class' => 'Eksekutif'],
            ['code' => 'KA2', 'name' => 'Anggrek', 'class' => 'Eksekutif'],
            ['code' => 'KA5', 'name' => 'Argo Semeru', 'class' => 'Eksekutif'],
            ['code' => 'KA6', 'name' => 'Argo Semeru', 'class' => 'Eksekutif'],
            ['code' => 'KA51', 'name' => 'Brawijaya', 'class' => 'Eksekutif'],
            ['code' => 'KA52', 'name' => 'Brawijaya', 'class' => 'Eksekutif'],
            ['code' => 'KA18', 'name' => 'Muria', 'class' => 'Eksekutif'],
        ])->mapWithKeys(fn (array $train) => [
            $train['code'] => Train::updateOrCreate(['code' => $train['code']], $train),
        ]);

        // Departure times follow the GAPEKA 2026 sample timetable. Prices and seat counts are demo values.
        $services = [
            ['train' => 'KA2', 'origin' => 'Gambir', 'destination' => 'Surabaya Pasarturi', 'departure' => '08:00', 'arrival_day' => 0, 'arrival' => '15:59', 'price' => 650000],
            ['train' => 'KA1', 'origin' => 'Surabaya Pasarturi', 'destination' => 'Gambir', 'departure' => '08:15', 'arrival_day' => 0, 'arrival' => '16:12', 'price' => 650000],
            ['train' => 'KA6', 'origin' => 'Gambir', 'destination' => 'Surabaya Gubeng', 'departure' => '06:10', 'arrival_day' => 0, 'arrival' => '16:45', 'price' => 600000],
            ['train' => 'KA5', 'origin' => 'Surabaya Gubeng', 'destination' => 'Gambir', 'departure' => '09:00', 'arrival_day' => 0, 'arrival' => '19:39', 'price' => 600000],
            ['train' => 'KA52', 'origin' => 'Gambir', 'destination' => 'Malang', 'departure' => '17:10', 'arrival_day' => 1, 'arrival' => '06:01', 'price' => 550000],
            ['train' => 'KA51', 'origin' => 'Malang', 'destination' => 'Gambir', 'departure' => '20:25', 'arrival_day' => 1, 'arrival' => '09:21', 'price' => 550000],
            ['train' => 'KA18', 'origin' => 'Gambir', 'destination' => 'Semarang Tawang', 'departure' => '16:35', 'arrival_day' => 0, 'arrival' => '21:55', 'price' => 350000],
        ];

        $start = now()->startOfDay();

        foreach (range(0, 29) as $day) {
            $serviceDate = $start->copy()->addDays($day);

            foreach ($services as $service) {
                $departure = $serviceDate->copy()->setTimeFromTimeString($service['departure']);

                if ($departure->isPast()) {
                    continue;
                }

                $arrival = $serviceDate->copy()
                    ->addDays($service['arrival_day'])
                    ->setTimeFromTimeString($service['arrival']);

                Schedule::firstOrCreate([
                    'train_id' => $trains[$service['train']]->id,
                    'origin' => $service['origin'],
                    'destination' => $service['destination'],
                    'departure_at' => $departure,
                ], [
                    'arrival_at' => $arrival,
                    'price' => $service['price'],
                    'total_seats' => 160,
                    'available_seats' => 160,
                ]);
            }
        }
    }
}
