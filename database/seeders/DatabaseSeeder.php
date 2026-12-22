<?php

namespace Database\Seeders;

use App\Models\Invoice;
use Illuminate\Database\Seeder;

// Fake data only (Faker). No real customers.
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');
        foreach (range(1, 20) as $i) {
            Invoice::create([
                'number' => sprintf('DEMO-%04d', $i),
                'customer_name' => $faker->company(),
                'items' => collect(range(1, rand(1, 4)))->map(fn () => [
                    'description' => $faker->words(3, true),
                    'qty' => rand(1, 5),
                    'price' => rand(10, 500) * 1000,
                ])->all(),
                'issued_at' => $faker->dateTimeBetween('-3 months'),
            ]);
        }
    }
}
