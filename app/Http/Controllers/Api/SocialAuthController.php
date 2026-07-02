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
     * Endpoint to verify a token sent directly from the Flutter app's Native SDK (Recommended approach)
     */
    public function verifyProviderToken(Request $request, string $provider): JsonResponse
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        try {
            // Verify the token with the provider (Google/Facebook) and get the user
            $socialUser = Socialite::driver($provider)->stateless()->userFromToken($request->token);
            $result = $this->authService->findOrCreateSocialUser($provider, $socialUser);

            return response()->json([
                'status' => 'success',
                'data' => [
                    'user' => new \App\Http\Resources\Api\UserResource($result['user']),
                    'token' => $result['token']
                ]
            ]);
        } catch (Exception $e) {
            Log::error('Social Token Verification Error [' . $provider . ']: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid token or verification failed: ' . $e->getMessage()
            ], 401);
        }
    }

    /**
     * Obtain the user information from the provider (Redirect/Web View approach).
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

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'data' => [
                        'user' => new \App\Http\Resources\Api\UserResource($result['user']),
                        'token' => $result['token']
                    ]
                ]);
            }

            // بدلاً من عرض صفحة فيها التوكن, نقوم بتوجيه المستخدم عبر Deep Link لتطبيق فلاتر
            // في فلاتر يجب استخدام package مثل uni_links او app_links لاستقبال التوكن
            $deepLinkUrl = env('MOBILE_DEEP_LINK', 'aounapp://auth/success');
            return redirect()->away($deepLinkUrl . '?token=' . $result['token']);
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
