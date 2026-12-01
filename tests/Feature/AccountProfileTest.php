<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_renders_social_profile_and_upload_form(): void
    {
        $user = User::factory()->create(['name' => 'Rina Kartika']);

        $this->actingAs($user)
            ->get(route('account.edit'))
            ->assertOk()
            ->assertSee('Rina Kartika')
            ->assertSee('Pesanan')
            ->assertSee('Ulasan')
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="avatar"', false);
    }

    public function test_user_can_upload_replace_and_delete_profile_avatar(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['name' => 'Andi Wijaya']);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $first = UploadedFile::fake()->createWithContent('foto1.png', $png);
        $this->actingAs($user)
            ->put(route('account.update'), [
                'name' => 'Andi Wijaya',
                'email' => $user->email,
                'avatar' => $first,
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $firstPath = $user->fresh()->avatar;
        $this->assertNotNull($firstPath);
        Storage::disk('public')->assertExists($firstPath);

        $this->get(route('account.edit'))
            ->assertOk()
            ->assertSee('storage/'.$firstPath, false);

        // Ganti foto lama: file lama ikut terhapus.
        $second = UploadedFile::fake()->createWithContent('foto2.png', $png);
        $this->put(route('account.update'), [
            'name' => 'Andi Wijaya',
            'email' => $user->email,
            'avatar' => $second,
        ])->assertSessionHasNoErrors();

        $secondPath = $user->fresh()->avatar;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Hapus foto profil.
        $this->delete(route('account.avatar.destroy'))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertNull($user->fresh()->avatar);
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_profile_rejects_invalid_avatar_files(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $svg = UploadedFile::fake()->create('xss.svg', 10, 'image/svg+xml');
        $this->actingAs($user)
            ->put(route('account.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $svg,
            ])
            ->assertSessionHasErrors('avatar');

        $this->assertNull($user->fresh()->avatar);
    }
}
