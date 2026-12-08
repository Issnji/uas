<?php

namespace Tests\Feature;

use App\Jobs\KirimEmailSelamatDatang;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_baru_bisa_login_dengan_google(): void
    {
        Queue::fake();
        Notification::fake();
        $admin = User::factory()->create(['role' => 'admin']);

        Socialite::fake('google', (new SocialiteUser)->map([
            'id' => '1234567890',
            'name' => 'Mahasiswa Uji',
            'email' => 'mahasiswa@gmail.com',
            'avatar' => 'https://example.com/a.png',
        ]));

        $this->get('/auth/google/callback')->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'mahasiswa@gmail.com', 'role' => 'buyer']);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'mahasiswa@gmail.com', 'google_id' => '1234567890']);
        Queue::assertPushed(KirimEmailSelamatDatang::class);
        Notification::assertSentTo($admin, UserBaruNotification::class);
    }

    public function test_halaman_dashboard_wajib_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
