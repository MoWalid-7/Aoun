<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AuthService;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Exception;

class SocialAuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Redirect the user to the provider authentication page.
     *
     * @param string $provider
     * @return RedirectResponse
     */
    public function redirectToProvider(string $provider): RedirectResponse
    {
        return Socialite::driver($provider)->stateless()->redirect();
    }

    /**
     * Obtain the user information from the provider.
     *
     * @param Request $request
     * @param string $provider
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse|\Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function handleProviderCallback(Request $request, string $provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();

            $result = $this->authService->findOrCreateSocialUser($provider, $socialUser);

            if (!$request->wantsJson()) {
                return view('auth.success', [
                    'token' => $result['token'],
                    'user' => $result['user']
                ]);
            }

            return response()->json([
                'status' => 'success',
                'data' => $result
            ]);
        } catch (Exception $e) {
            Log::error('Social Login Error [' . $provider . ']: ' . $e->getMessage(), [
                'exception' => $e
            ]);

            if (!$request->wantsJson()) {
                return redirect('/social-login')->withErrors(['error' => 'Social login failed: ' . $e->getMessage()]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Social login failed: ' . $e->getMessage()
            ], 401);
        }
    }
}
