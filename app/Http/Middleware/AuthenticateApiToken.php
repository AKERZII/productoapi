<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    /**
     * Valida el token Bearer (hash SHA-256 en api_tokens) y resuelve el usuario.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $bearer = $request->bearerToken();

        if (! $bearer) {
            return response()->json(['message' => 'No autenticado: falta el token Bearer.'], 401);
        }

        $token = ApiToken::with('user')
            ->where('token_hash', hash('sha256', $bearer))
            ->first();

        if (! $token || $token->estaExpirado() || ! $token->user) {
            return response()->json(['message' => 'Token inválido o expirado.'], 401);
        }

        $token->forceFill(['last_used_at' => now()])->save();

        $request->attributes->set('api_token', $token);
        $request->setUserResolver(fn () => $token->user);

        return $next($request);
    }
}
