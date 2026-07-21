<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\TokenVault;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirect;
use Throwable;

class OAuthController extends Controller
{
    public function __construct(private readonly TokenVault $vault)
    {
    }

    public function redirect(string $platform): SymfonyRedirect
    {
        $config = config("platforms.$platform");
        abort_if($config === null, 404);

        return Socialite::driver($config['driver'])
            ->scopes($config['scopes'])
            ->with($config['redirect_params'])
            ->redirect();
    }

    public function callback(Request $request, string $platform): RedirectResponse
    {
        $frontend = rtrim(config('app.frontend_url'), '/');

        if (! $request->user()) {
            return redirect()->away("$frontend/login?error=session_expired");
        }

        $config = config("platforms.$platform");
        abort_if($config === null, 404);

        if ($request->has('error')) {
            // User denied the consent screen
            return redirect()->away("$frontend/accounts?error=denied&platform=$platform");
        }

        try {
            $socialiteUser = Socialite::driver($config['driver'])->user();
            $this->vault->storeFromSocialite($request->user(), $platform, $socialiteUser);
        } catch (Throwable $e) {
            Log::warning("OAuth callback failed for $platform", ['exception' => $e]);

            return redirect()->away("$frontend/accounts?error=oauth_failed&platform=$platform");
        }

        return redirect()->away("$frontend/accounts?connected=$platform");
    }
}
