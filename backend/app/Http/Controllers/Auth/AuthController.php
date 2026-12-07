<?php




namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CentralDBUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use LogicException;
use SocialiteProviders\Keycloak\Provider as KeycloakProvider;

class AuthController extends Controller
{
    public function redirectToKeycloak(): RedirectResponse
    {
        return $this->keycloakProvider()
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    public function handleKeycloakCallback(Request $request): RedirectResponse|Response
    {
        $identity = $this->keycloakProvider()->user();

        if (! $identity instanceof SocialiteUser) {
            throw new LogicException('Keycloak returned an unsupported identity response.');
        }

        $subject = (string) $identity->getId();
        $email = strtolower(trim((string) $identity->getEmail()));

        if (
            $subject === ''
            || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ($identity->getRaw()['email_verified'] ?? false) !== true
        ) {
            return response()->view('auth.keycloak-error', [
                'message' => 'Keycloak must provide a valid, verified email address to continue.',
            ], 403);
        }

        $userByProviderId = CentralDBUser::withTrashed()
            ->where('provider', 'keycloak')
            ->where('provider_id', $subject)
            ->first();
        $userByEmail = CentralDBUser::withTrashed()
            ->where('email', $email)
            ->first();

        if (
            $userByProviderId
            && $userByEmail
            && $userByProviderId->getKey() !== $userByEmail->getKey()
        ) {
            return response()->view('auth.keycloak-error', [
                'message' => 'This Keycloak account is already linked to a different PicEra Pro account.',
            ], 409);
        }

        $user = $userByProviderId ?? $userByEmail;

        if ($user?->trashed()) {
            return response()->view('auth.keycloak-error', [
                'message' => 'This PicEra Pro account is inactive. Please contact support.',
            ], 403);
        }

        if (
            $user
            && filled($user->provider)
            && (
                $user->provider !== 'keycloak'
                || $user->provider_id && $user->provider_id !== $subject
            )
        ) {
            return response()->view('auth.keycloak-error', [
                'message' => 'This email is already linked to a different sign-in provider.',
            ], 409);
        }

        if ($user && (string) $user->status !== '1') {
            return response()->view('auth.keycloak-error', [
                'message' => 'This PicEra Pro account is inactive. Please contact support.',
            ], 403);
        }

        $attributes = [
            'name' => $identity->getName() ?: $identity->getNickname() ?: $email,
            'email' => $email,
            'provider' => 'keycloak',
            'provider_id' => $subject,
            'username' => $user?->username ?: $this->usernameFor(
                $identity->getNickname() ?: Str::before($email, '@'),
                $subject,
                $user,
            ),
            'email_verified_at' => now(),
            'registered_from' => $user?->registered_from ?: 'frontend',
        ];

        if (! $user) {
            $attributes += [
                'password' => Hash::make(Str::random(64)),
                'role_id' => config('services.keycloak.default_role_id'),
                'status' => '1',
                'avatar' => $identity->getRaw()['picture'] ?? null,
            ];
            $user = CentralDBUser::create($attributes);
        } else {
            $user->fill($attributes)->save();
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $logoutUrl = $this->keycloakProvider()->getLogoutUrl(
            config('app.url'),
            config('services.keycloak.client_id'),
        );

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->away($logoutUrl);
    }

    private function usernameFor(string $candidate, string $subject, ?CentralDBUser $user): string
    {
        $username = Str::of($candidate)
            ->lower()
            ->replaceMatches('/[^a-z0-9._-]+/', '-')
            ->trim('._-')
            ->limit(40, '')
            ->toString();

        if ($username === '') {
            $username = 'client';
        }

        $query = CentralDBUser::withTrashed()->where('username', $username);

        if ($user) {
            $query->where('id', '<>', $user->getKey());
        }

        if (! $query->exists()) {
            return $username;
        }

        return Str::limit($username, 41, '').'-'.substr(hash('sha256', $subject), 0, 8);
    }

    private function keycloakProvider(): KeycloakProvider
    {
        $provider = Socialite::driver('keycloak');

        if (! $provider instanceof KeycloakProvider) {
            throw new LogicException('The Keycloak Socialite provider is not registered.');
        }

        return $provider;
    }
}