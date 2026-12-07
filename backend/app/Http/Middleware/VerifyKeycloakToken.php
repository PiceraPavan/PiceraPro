<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class VerifyKeycloakToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Access token is required.',
            ], 401);
        }

        try {
            $issuer = rtrim(config('services.keycloak.issuer'), '/');
            $audience = config('services.keycloak.api_audience');

            $discovery = Cache::remember(
                'keycloak.discovery',
                3600,
                fn() => Http::acceptJson()
                    ->timeout(5)
                    ->get($issuer . '/.well-known/openid-configuration')
                    ->throw()
                    ->json()
            );

            if (($discovery['issuer'] ?? null) !== $issuer) {
                throw new \UnexpectedValueException('Invalid discovery issuer.');
            }

            $jwks = Cache::remember(
                'keycloak.jwks',
                3600,
                fn() => Http::acceptJson()
                    ->timeout(5)
                    ->get($discovery['jwks_uri'])
                    ->throw()
                    ->json()
            );

            $jwks['keys'] = array_values(array_filter(
                $jwks['keys'] ?? [],
                fn($key) =>
                    ($key['kty'] ?? null) === 'RSA'
                    && ($key['alg'] ?? 'RS256') === 'RS256'
                    && ($key['use'] ?? 'sig') === 'sig'
            ));

            $keys = JWK::parseKeySet($jwks, 'RS256');

            $payload = JWT::decode($token, $keys);

            if (($payload->iss ?? null) !== $issuer) {
                throw new \UnexpectedValueException('Invalid token issuer.');
            }

            $tokenAudiences = (array) ($payload->aud ?? []);

            if (
                !$audience ||
                !in_array($audience, $tokenAudiences, true)
            ) {
                throw new \UnexpectedValueException('Invalid token audience.');
            }

            $request->attributes->set('keycloak_user', $payload);

        } catch (Throwable $e) {

            Log::error('Keycloak Token Verification Failed', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'issuer_config' => config('services.keycloak.issuer'),
                'audience_config' => config('services.keycloak.api_audience'),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired Keycloak access token.',
            ], 401);
        }

        return $next($request);
    }
}