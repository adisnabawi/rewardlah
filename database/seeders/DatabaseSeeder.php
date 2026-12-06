<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Company;
use App\Models\Department;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo data for local development. All demo accounts use the password "password".
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('Refusing to seed demo accounts in production.');

            return;
        }

        $company = Company::firstOrCreate(
            ['name' => 'RewardLah'],
            ['ssm' => '123456789', 'address' => '123, Jalan 123, Taman 123, 12345, Kuala Lumpur'],
        );

        $departments = collect([
            'Sales' => '#9c6efc',
            'Marketing' => '#ff6b6b',
            'Finance' => '#feca57',
            'Human Resource' => '#48dbfb',
            'IT' => '#1dd1a1',
        ])->map(fn ($color, $name) => Department::firstOrCreate(
            ['name' => $name, 'company_id' => $company->id],
            ['color' => $color],
        ))->values();

        $admin = User::where('email', 'admin@rewardlah.my')->first()
            ?? User::factory()->admin()->create([
                'name' => 'Admin User',
                'email' => 'admin@rewardlah.my',
                'company_id' => $company->id,
                'points' => 10000,
                'wallet_points' => 1000,
            ]);

        $adis = User::where('email', 'adis@rewardlah.my')->first()
            ?? User::factory()->create([
                'name' => 'Adis',
                'email' => 'adis@rewardlah.my',
                'company_id' => $company->id,
                'department_id' => $departments->firstWhere('name', 'IT')->id,
                'points' => 1180,
            ]);

        if (User::where('company_id', $company->id)->count() < 12) {
            User::factory(10)
                ->sequence(fn ($sequence) => [
                    'department_id' => $departments[$sequence->index % $departments->count()]->id,
                ])
                ->create([
                    'company_id' => $company->id,
                    'points' => fn () => fake()->numberBetween(20, 1000),
                ]);
        }

        $products = [
            ['id' => 1, 'name' => 'Lumos Ray Cinema Projector', 'description' => 'Complete home cinema experience with a 150-inch projected screen, 1080p resolution and dual built-in Dolby Audio speakers.', 'redeem_points' => 10000, 'price' => 620, 'image' => '/img/products/1.png'],
            ['id' => 2, 'name' => 'JBL Flip 6 Portable Waterproof Speaker', 'description' => 'Waterproof, dustproof speaker with 12 hours of battery life and powerful JBL Original Pro Sound.', 'redeem_points' => 8000, 'price' => 560, 'image' => '/img/products/2.png'],
            ['id' => 3, 'name' => 'JBL Tune 230NC TWS True Wireless Buds', 'description' => 'Active noise cancelling earbuds with JBL Pure Bass sound and up to 40 hours of playback.', 'redeem_points' => 7000, 'price' => 389, 'image' => '/img/products/3.png'],
            ['id' => 4, 'name' => 'Netflix Gift Card (RM50)', 'description' => 'Enjoy watching Netflix.', 'redeem_points' => 700, 'price' => 50, 'image' => '/img/products/4.png'],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['id' => $product['id']], $product);
        }

        foreach ([4 => 5, 3 => 2] as $productId => $quantity) {
            $purchase = Purchase::firstOrNew(['product_id' => $productId, 'company_id' => $company->id]);
            $purchase->user_id = $admin->id;
            $purchase->quantity = $quantity;
            $purchase->save();
        }

        if (Transaction::where('company_id', $company->id)->doesntExist()) {
            $employees = User::where('company_id', $company->id)->get();
            $remarks = ['Great job on the release!', 'Thanks for the help', 'Awesome presentation', 'Saved the day', null, 'Thanks for mentoring me'];

            foreach (range(1, 40) as $i) {
                [$sender, $receiver] = $employees->random(2)->all();
                $tx = new Transaction;
                $tx->forceFill([
                    'points' => fake()->randomElement([5, 10, 10, 15, 20, 25]),
                    'sender_id' => $sender->id,
                    'receiver_id' => $receiver->id,
                    'remarks' => $remarks[array_rand($remarks)],
                    'company_id' => $company->id,
                    'created_at' => now()->subDays(fake()->numberBetween(0, 13))->subMinutes(fake()->numberBetween(0, 600)),
                ])->save();
            }
        }

        if (Booking::where('user_id', $adis->id)->doesntExist()) {
            $mentor = User::where('company_id', $company->id)->where('level', User::LEVEL_EMPLOYEE)
                ->whereKeyNot($adis->id)->orderByDesc('points')->first();
            $booking = new Booking;
            $booking->forceFill([
                'company_id' => $company->id,
                'mentor_id' => $mentor->id,
                'user_id' => $adis->id,
                'start_date' => now()->addDays(2)->setTime(10, 0),
                'end_date' => now()->addDays(2)->setTime(11, 0),
                'points' => 10,
                'remarks' => 'Career growth chat',
            ])->save();
        }
    }
}
