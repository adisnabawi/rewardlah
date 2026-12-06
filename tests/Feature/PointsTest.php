<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_send_points_to_colleague(): void
    {
        $sender = User::factory()->create(['wallet_points' => 100]);
        $receiver = User::factory()->create(['company_id' => $sender->company_id, 'points' => 0]);

        $this->actingAs($sender)
            ->post(route('dashboard.points.send'), ['employee_id' => $receiver->id, 'points' => 30, 'remarks' => 'Thanks'])
            ->assertSessionHas('success');

        $this->assertEquals(70, $sender->fresh()->wallet_points);
        $this->assertEquals(30, $receiver->fresh()->points);
        $this->assertDatabaseHas('transactions', ['sender_id' => $sender->id, 'receiver_id' => $receiver->id, 'points' => 30]);
    }

    public function test_cannot_send_more_than_wallet_balance(): void
    {
        $sender = User::factory()->create(['wallet_points' => 10]);
        $receiver = User::factory()->create(['company_id' => $sender->company_id]);

        $this->actingAs($sender)
            ->post(route('dashboard.points.send'), ['employee_id' => $receiver->id, 'points' => 50])
            ->assertSessionHas('error');

        $this->assertEquals(10, $sender->fresh()->wallet_points);
        $this->assertEquals(0, $receiver->fresh()->points);
    }

    public function test_cannot_send_negative_or_zero_points(): void
    {
        $sender = User::factory()->create(['wallet_points' => 10]);
        $receiver = User::factory()->create(['company_id' => $sender->company_id, 'points' => 500]);

        foreach ([-100, 0, 1.5] as $points) {
            $this->actingAs($sender)
                ->post(route('dashboard.points.send'), ['employee_id' => $receiver->id, 'points' => $points])
                ->assertSessionHasErrors('points');
        }

        $this->assertEquals(500, $receiver->fresh()->points);
        $this->assertEquals(10, $sender->fresh()->wallet_points);
    }

    public function test_cannot_send_points_to_another_company(): void
    {
        $sender = User::factory()->create(['wallet_points' => 100]);
        $outsider = User::factory()->create();

        $this->actingAs($sender)
            ->post(route('dashboard.points.send'), ['employee_id' => $outsider->id, 'points' => 10])
            ->assertSessionHasErrors('employee_id');

        $this->assertEquals(0, $outsider->fresh()->points);
        $this->assertSame(0, Transaction::count());
    }

    public function test_cannot_send_points_to_self(): void
    {
        $sender = User::factory()->create(['wallet_points' => 100, 'points' => 0]);

        $this->actingAs($sender)
            ->post(route('dashboard.points.send'), ['employee_id' => $sender->id, 'points' => 10])
            ->assertSessionHasErrors('employee_id');

        $this->assertEquals(0, $sender->fresh()->points);
    }
}
