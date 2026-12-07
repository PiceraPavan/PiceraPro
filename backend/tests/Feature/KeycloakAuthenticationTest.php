<?php

namespace Tests\Feature;

use App\Models\CentralDBUser;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use SocialiteProviders\Keycloak\Provider as KeycloakProvider;
use Tests\TestCase;

class KeycloakAuthenticationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.connections.central' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);
        DB::purge('central');

        Schema::connection('central')->create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('provider')->nullable();
            $table->string('provider_id')->nullable();
            $table->string('username', 50)->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('registered_from')->nullable();
            $table->string('password');
            $table->string('avatar')->nullable();
            $table->unsignedBigInteger('role_id')->default(3);
            $table->string('status')->default('1');
            $table->softDeletes();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->text('features')->nullable();
            $table->text('description')->nullable();
            $table->string('link')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function test_keycloak_callback_creates_a_central_client_and_authenticates_it(): void
    {
        $this->mockKeycloakIdentity();

        $response = $this->get(route('keycloak.callback'));

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated('web');

        $user = DB::connection('central')->table('users')->first();

        $this->assertSame('keycloak', $user->provider);
        $this->assertSame('keycloak-user-123', $user->provider_id);
        $this->assertSame(6, (int) $user->role_id);
        $this->assertSame('1', (string) $user->status);
        $this->assertSame('frontend', $user->registered_from);
        $this->assertNotSame('keycloak-user-123', $user->password);
    }

    public function test_login_route_redirects_to_keycloak(): void
    {
        config([
            'services.keycloak.base_url' => 'https://keycloak.example.test',
            'services.keycloak.realms' => 'picera',
            'services.keycloak.client_id' => 'picera-web',
            'services.keycloak.client_secret' => 'test-secret',
            'services.keycloak.redirect' => 'http://localhost/auth/keycloak/callback',
        ]);

        $response = $this->get(route('login'));

        $response->assertRedirect();
        $this->assertStringContainsString(
            '/realms/picera/protocol/openid-connect/auth',
            $response->headers->get('Location'),
        );
    }

    public function test_keycloak_callback_links_a_verified_email_to_an_existing_central_user(): void
    {
        $userId = DB::connection('central')->table('users')->insertGetId([
            'name' => 'Existing Client',
            'email' => 'client@example.com',
            'password' => 'existing-hash',
            'role_id' => 6,
            'status' => '1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->mockKeycloakIdentity();

        $response = $this->get(route('keycloak.callback'));

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs(
            CentralDBUser::findOrFail($userId),
            'web',
        );
        $this->assertSame(
            1,
            DB::connection('central')->table('users')->where('email', 'client@example.com')->count(),
        );
        $this->assertSame(
            'keycloak-user-123',
            DB::connection('central')->table('users')->where('id', $userId)->value('provider_id'),
        );
    }

    public function test_keycloak_callback_rejects_an_unverified_email(): void
    {
        $this->mockKeycloakIdentity(emailVerified: false);

        $response = $this->get(route('keycloak.callback'));

        $response->assertForbidden();
        $response->assertSee('verified email address');
        $this->assertSame(0, DB::connection('central')->table('users')->count());
        $this->assertGuest('web');
    }

    public function test_authenticated_central_user_can_open_dashboard_and_profile(): void
    {
        $user = CentralDBUser::create([
            'name' => 'PicEra Client',
            'email' => 'client@example.com',
            'username' => 'client',
            'password' => 'test-password',
            'role_id' => 6,
            'status' => '1',
        ]);

        $this->actingAs($user, 'web');

        DB::table('services')->insert([
            'title' => 'Wedding Photo Editing',
            'slug' => 'wedding-photo-editing',
            'is_active' => true,
        ]);

        $dashboard = $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Choose Service Category')
            ->assertSee('Wedding Photo Editing');

        $dashboard->assertSee('class="site-header"', false)
            ->assertSee('class="app-footer"', false)
            ->assertDontSee('id="sidebar"', false);

        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Your name and email are managed by Keycloak.')
            ->assertSee('class="site-header"', false)
            ->assertSee('class="app-footer"', false);
    }

    private function mockKeycloakIdentity(bool $emailVerified = true): void
    {
        $identity = SocialiteUser::fake([
            'id' => 'keycloak-user-123',
            'nickname' => 'client',
            'name' => 'PicEra Client',
            'email' => 'client@example.com',
            'avatar' => null,
        ]);
        $identity->setRaw([
            'sub' => 'keycloak-user-123',
            'preferred_username' => 'client',
            'name' => 'PicEra Client',
            'email' => 'client@example.com',
            'email_verified' => $emailVerified,
        ]);

        $provider = Mockery::mock(KeycloakProvider::class);
        $provider->shouldReceive('user')->once()->andReturn($identity);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('keycloak')
            ->andReturn($provider);
    }
}
