<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_renders(): void
    {
        $this->actingAs(User::factory()->create())->get(route('profile.edit'))->assertOk();
    }

    public function test_user_can_update_details_and_upload_avatar(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'New Name',
            'email' => 'new@example.com',
            'avatar' => UploadedFile::fake()->image('me.png', 200, 200),
        ])->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('New Name', $user->name);
        $this->assertSame('new@example.com', $user->email);
        $this->assertStringStartsWith('avatars/', $user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);
        $this->assertStringContainsString('/storage/avatars/', $user->avatarUrl());
    }

    public function test_replacing_avatar_deletes_old_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), ['name' => $user->name, 'email' => $user->email, 'avatar' => UploadedFile::fake()->image('a.png', 100, 100)]);
        $old = $user->fresh()->avatar_path;
        $this->actingAs($user)->put(route('profile.update'), ['name' => $user->name, 'email' => $user->email, 'avatar' => UploadedFile::fake()->image('b.png', 100, 100)]);

        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($user->fresh()->avatar_path);
    }

    public function test_avatar_rejects_non_images_and_svg(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        foreach ([
            UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
            UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
            UploadedFile::fake()->image('huge.png', 200, 200)->size(5000),
        ] as $file) {
            $this->actingAs($user)->put(route('profile.update'), [
                'name' => $user->name, 'email' => $user->email, 'avatar' => $file,
            ])->assertSessionHasErrors('avatar');
        }

        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_cannot_take_another_users_email(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), ['name' => 'Name', 'email' => $other->email])
            ->assertSessionHasErrors('email');
    }

    public function test_profile_update_cannot_change_privileged_fields(): void
    {
        $user = User::factory()->create(['points' => 10]);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name, 'email' => $user->email, 'level' => 1, 'points' => 99999, 'company_id' => 999,
        ]);

        $user->refresh();
        $this->assertFalse($user->isAdmin());
        $this->assertEquals(10, $user->points);
        $this->assertNotSame(999, $user->company_id);
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'wrong',
            'password' => 'new-password-1',
            'password_confirmation' => 'new-password-1',
        ])->assertSessionHasErrorsIn('password', 'current_password');

        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'new-password-1',
            'password_confirmation' => 'new-password-1',
        ])->assertSessionHas('success');

        $this->assertTrue(Hash::check('new-password-1', $user->fresh()->password));
    }

    public function test_user_can_remove_avatar(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('profile.update'), ['name' => $user->name, 'email' => $user->email, 'avatar' => UploadedFile::fake()->image('a.png', 100, 100)]);
        $path = $user->fresh()->avatar_path;

        $this->actingAs($user)->delete(route('profile.avatar.destroy'))->assertRedirect(route('profile.edit'));

        $this->assertNull($user->fresh()->avatar_path);
        Storage::disk('public')->assertMissing($path);
    }
}
