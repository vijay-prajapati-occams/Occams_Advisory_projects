<?php

namespace App\Tenancy;

use App\Models\Agency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Secure preview links for unpublished websites.
 *
 * A preview URL carries the agency's random preview token once. It is exchanged for an
 * encrypted, HTTP-only cookie scoped to that host, so the token does not linger in URLs,
 * referrers or analytics. Regenerating the token instantly revokes every outstanding link.
 */
final class PreviewAccess
{
    public function cookieName(Agency $agency): string
    {
        return 'taf_preview_'.$agency->getKey();
    }

    public function handleTokenExchange(Request $request, Agency $agency): ?RedirectResponse
    {
        $token = $request->query('preview');

        if (! is_string($token) || $token === '') {
            return null;
        }

        $clean = $request->fullUrlWithoutQuery(['preview']);

        if (! hash_equals($agency->preview_token, $token)) {
            return redirect($clean);
        }

        return redirect($clean)->withCookie(cookie(
            name: $this->cookieName($agency),
            value: $this->signature($agency),
            minutes: (int) config('tenancy.preview_session_minutes', 120),
            path: '/',
            secure: $request->isSecure(),
            httpOnly: true,
            sameSite: 'lax',
        ));
    }

    public function allows(Request $request, Agency $agency): bool
    {
        $cookie = $request->cookie($this->cookieName($agency));

        return is_string($cookie) && hash_equals($this->signature($agency), $cookie);
    }

    private function signature(Agency $agency): string
    {
        return hash_hmac('sha256', $agency->getKey().'|'.$agency->preview_token, (string) config('app.key'));
    }
}
