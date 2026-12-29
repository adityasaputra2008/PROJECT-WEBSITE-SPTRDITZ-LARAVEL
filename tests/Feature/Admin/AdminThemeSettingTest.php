<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminThemeSettingTest extends TestCase
{
    use RefreshDatabase;

    private function createOwner(): User
    {
        return User::factory()->create([
            'email' => config('app.admin_email', env('ADMIN_EMAIL', 'admin@sptrditz.com')),
        ]);
    }

    public function test_guest_cannot_access_theme_settings(): void
    {
        $this->get(route('admin.settings.edit'))->assertRedirect(route('admin.login'));
    }

    public function test_owner_can_update_background_theme_and_it_reflects_on_home_and_shop(): void
    {
        $owner = $this->createOwner();

        $this->actingAs($owner)
            ->put(route('admin.settings.update'), [
                'background_theme' => 'clouds-sky',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('clouds-sky', SiteSetting::backgroundTheme());

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-bg-theme="clouds-sky"', false);

        $this->get(route('shop'))
            ->assertOk()
            ->assertSee('data-bg-theme="clouds-sky"', false);
    }

    public function test_owner_cannot_save_invalid_theme_preset(): void
    {
        $owner = $this->createOwner();

        $this->actingAs($owner)
            ->put(route('admin.settings.update'), [
                'background_theme' => 'invalid-injected-theme',
            ])
            ->assertSessionHasErrors('background_theme');
    }
}
