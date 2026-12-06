<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Team Lunch Voucher',
            'description' => 'Lunch on us.',
            'redeem_points' => 300,
            'price' => 30,
            'quantity' => 5,
            'image' => UploadedFile::fake()->image('lunch.png', 400, 300),
        ];
    }

    public function test_admin_can_view_create_form(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('dashboard.product.create'))
            ->assertOk()
            ->assertSee('Create reward');
    }

    public function test_employee_cannot_create_reward(): void
    {
        Storage::fake('public');
        $employee = User::factory()->create();

        $this->actingAs($employee)->get(route('dashboard.product.create'))->assertForbidden();
        $this->actingAs($employee)->post(route('dashboard.product.store'), $this->payload())->assertForbidden();
        $this->assertSame(0, Product::count());
    }

    public function test_admin_can_create_reward_with_initial_stock(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('dashboard.product.store'), $this->payload())
            ->assertRedirect(route('dashboard.product'))
            ->assertSessionHas('success');

        $product = Product::sole();
        $this->assertSame('Team Lunch Voucher', $product->name);
        $this->assertSame($admin->company_id, $product->company_id);
        $this->assertStringStartsWith('products/', $product->image);
        Storage::disk('public')->assertExists($product->image);

        $purchase = Purchase::sole();
        $this->assertSame($product->id, $purchase->product_id);
        $this->assertSame($admin->company_id, $purchase->company_id);
        $this->assertSame(5, $purchase->quantity);
    }

    public function test_reward_without_stock_creates_no_purchase(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('dashboard.product.store'), $this->payload(['quantity' => 0]));

        $this->assertSame(1, Product::count());
        $this->assertSame(0, Purchase::count());
    }

    public function test_image_must_be_a_raster_image(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('dashboard.product.store'), $this->payload([
                'image' => UploadedFile::fake()->create('evil.svg', 1, 'image/svg+xml'),
            ]))
            ->assertSessionHasErrors('image');

        $this->assertSame(0, Product::count());
    }

    public function test_custom_reward_is_only_visible_to_its_company(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();
        $catalogue = Product::factory()->create(['name' => 'Shared Catalogue Item']);
        $custom = Product::factory()->create(['name' => 'Secret Company Perk']);
        $custom->company_id = $otherAdmin->company_id;
        $custom->save();

        $this->actingAs($admin)->get(route('dashboard.product'))
            ->assertOk()
            ->assertSee($catalogue->name)
            ->assertDontSee($custom->name);

        $this->actingAs($otherAdmin)->get(route('dashboard.product'))
            ->assertSee($catalogue->name)
            ->assertSee($custom->name);
    }

    public function test_admin_cannot_stock_another_companys_reward(): void
    {
        $admin = User::factory()->admin()->create();
        $custom = Product::factory()->create();
        $custom->company_id = User::factory()->admin()->create()->company_id;
        $custom->save();

        $this->actingAs($admin)
            ->post(route('dashboard.product.add'), ['product_id' => $custom->id, 'quantity' => 1])
            ->assertSessionHasErrors('product_id');

        $this->assertSame(0, Purchase::count());
    }
}
