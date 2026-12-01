<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function test_guest_can_open_login_form_and_is_redirected_to_login_from_dashboard(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke UKS')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('css/login.css')
            ->assertDontSee('Ingat saya')
            ->assertDontSee('Google')
            ->assertDontSee('Facebook')
            ->assertDontSee('Sign up');

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_middleware_rejects_regular_users(): void
    {
        $request = Request::create('/siswa/create');
        $request->setUserResolver(fn () => new User(['role' => 'user']));

        $this->expectException(HttpException::class);

        (new EnsureUserIsAdmin)->handle($request, fn () => response('allowed'));
    }

    public function test_admin_middleware_allows_admins(): void
    {
        $request = Request::create('/siswa/create');
        $request->setUserResolver(fn () => new User(['role' => 'admin']));

        $response = (new EnsureUserIsAdmin)->handle($request, fn () => response('allowed'));

        $this->assertSame('allowed', $response->getContent());
    }

    public function test_regular_users_cannot_access_the_admin_dashboard(): void
    {
        $this->actingAs(new User(['role' => 'user']))
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
