<?php

namespace Tests\Feature;

use App\Models\Redeem;
use App\Models\Transaction;
use App\Models\User;
use App\Support\Gamification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GamificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tier_boundaries_and_progress(): void
    {
        $this->assertSame('Rookie', Gamification::tier(0)['name']);
        $this->assertSame('Bronze', Gamification::tier(250)['name']);
        $this->assertSame(50, Gamification::tier(500)['progress']); // halfway Bronze -> Silver
        $this->assertSame(250.0, Gamification::tier(500)['to_next']);

        $legend = Gamification::tier(10000);
        $this->assertSame('Legend', $legend['name']);
        $this->assertNull($legend['next']);
        $this->assertSame(100, $legend['progress']);
    }

    public function test_redeeming_does_not_lower_level(): void
    {
        $user = User::factory()->create(['points' => 100]);
        $redeem = new Redeem;
        $redeem->forceFill(['product_id' => 1, 'user_id' => $user->id, 'company_id' => $user->company_id, 'points' => 700])->save();

        $this->assertSame('Silver', Gamification::tierFor($user)['name']);
    }

    public function test_giving_streak_counts_consecutive_days(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create(['company_id' => $user->company_id]);

        foreach ([0, 1, 2, 4] as $daysAgo) {
            $tx = new Transaction;
            $tx->forceFill([
                'points' => 5, 'sender_id' => $user->id, 'receiver_id' => $other->id,
                'company_id' => $user->company_id, 'created_at' => now()->subDays($daysAgo),
            ])->save();
        }

        $this->assertSame(3, Gamification::givingStreak($user));
        $this->assertSame(0, Gamification::givingStreak($other));
    }

    public function test_achievements_unlock(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create(['company_id' => $user->company_id]);

        $this->assertFalse(Gamification::achievements($user)->firstWhere('key', 'first-thanks')['unlocked']);

        $tx = new Transaction;
        $tx->forceFill(['points' => 5, 'sender_id' => $user->id, 'receiver_id' => $other->id, 'company_id' => $user->company_id])->save();

        $this->assertTrue(Gamification::achievements($user)->firstWhere('key', 'first-thanks')['unlocked']);
    }
}
