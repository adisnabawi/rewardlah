<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedeemAndMentorTest extends TestCase
{
    use RefreshDatabase;

    private function stock(User $admin, Product $product, int $quantity): Purchase
    {
        $purchase = new Purchase;
        $purchase->forceFill([
            'product_id' => $product->id,
            'user_id' => $admin->id,
            'company_id' => $admin->company_id,
            'quantity' => $quantity,
        ])->save();

        return $purchase;
    }

    public function test_employee_can_redeem_stocked_reward(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = User::factory()->create(['company_id' => $admin->company_id, 'points' => 600]);
        $purchase = $this->stock($admin, Product::factory()->create(['redeem_points' => 500]), 1);

        $this->actingAs($employee)
            ->post(route('dashboard.redeem.add'), ['purchase_id' => $purchase->id])
            ->assertSessionHas('success');

        $this->assertEquals(100, $employee->fresh()->points);
        $this->assertSame(0, $purchase->fresh()->quantity);
    }

    public function test_redeem_fails_without_enough_points_and_changes_nothing(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = User::factory()->create(['company_id' => $admin->company_id, 'points' => 100]);
        $purchase = $this->stock($admin, Product::factory()->create(['redeem_points' => 500]), 1);

        $this->actingAs($employee)
            ->post(route('dashboard.redeem.add'), ['purchase_id' => $purchase->id])
            ->assertSessionHas('error', 'Insufficient points');

        $this->assertEquals(100, $employee->fresh()->points);
        $this->assertSame(1, $purchase->fresh()->quantity);
    }

    public function test_cannot_redeem_another_companys_stock(): void
    {
        $otherAdmin = User::factory()->admin()->create();
        $employee = User::factory()->create(['points' => 1000]);
        $purchase = $this->stock($otherAdmin, Product::factory()->create(['redeem_points' => 500]), 1);

        $this->actingAs($employee)
            ->post(route('dashboard.redeem.add'), ['purchase_id' => $purchase->id])
            ->assertSessionHas('error', 'Invalid purchase');

        $this->assertSame(1, $purchase->fresh()->quantity);
    }

    public function test_mentor_name_is_not_injected_into_javascript(): void
    {
        $employee = User::factory()->create();
        User::factory()->create([
            'company_id' => $employee->company_id,
            'name' => "x');alert(1);//",
        ]);

        $this->actingAs($employee)->get(route('dashboard.mentor'))
            ->assertOk()
            ->assertDontSee('onclick=', false)
            ->assertSee('data-mentor-name="x&#039;);alert(1);//"', false);
    }

    public function test_overlapping_mentor_booking_is_rejected(): void
    {
        $employee = User::factory()->create(['points' => 100]);
        $mentor = User::factory()->create(['company_id' => $employee->company_id]);
        $start = now()->addDay()->setTime(10, 0);

        $this->actingAs($employee)->post(route('dashboard.mentor.book'), [
            'mentor_id' => $mentor->id,
            'start_date' => $start->toDateTimeString(),
            'end_date' => $start->copy()->addHours(2)->toDateTimeString(),
            'points' => 10,
        ])->assertSessionHas('success');

        // Starts inside the existing booking and ends after it.
        $this->actingAs($employee)->post(route('dashboard.mentor.book'), [
            'mentor_id' => $mentor->id,
            'start_date' => $start->copy()->addHour()->toDateTimeString(),
            'end_date' => $start->copy()->addHours(3)->toDateTimeString(),
            'points' => 10,
        ])->assertSessionHas('error', 'Mentor is not available for the selected date');

        $this->assertSame(1, Booking::count());
    }

    public function test_cannot_book_mentor_from_another_company_or_self(): void
    {
        $employee = User::factory()->create(['points' => 100]);
        $outsider = User::factory()->create();
        $start = now()->addDay();

        foreach ([$outsider->id, $employee->id] as $mentorId) {
            $this->actingAs($employee)->post(route('dashboard.mentor.book'), [
                'mentor_id' => $mentorId,
                'start_date' => $start->toDateTimeString(),
                'end_date' => $start->copy()->addHour()->toDateTimeString(),
                'points' => 10,
            ])->assertSessionHasErrors('mentor_id');
        }

        $this->assertSame(0, Booking::count());
    }
}
