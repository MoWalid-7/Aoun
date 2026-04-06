<?php

namespace App\Services;

use App\Models\User;
use App\Models\Foundation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;

class AuthService
{
    /**
     * Register a new user (Donor or Foundation Admin).
     *
     * @param array $data
     * @return array
     * @throws Exception
     */
    public function register(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'], // donor, foundation_admin
                'preferred_donation' => $data['preferred_donation'] ?? null,
            ]);

            if ($data['role'] === 'foundation_admin' && isset($data['foundation'])) {
                Foundation::create(array_merge($data['foundation'], ['user_id' => $user->id]));
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user' => $user->load('foundation'),
                'token' => $token,
            ];
        });
    }

    /**
     * Login user.
     *
     * @param string $email
     * @param string $password
     * @return array
     * @throws Exception
     */
    public function login(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw new Exception("Invalid credentials.");
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user->load('foundation'),
            'token' => $token,
        ];
    }

    /**
     * Find or create a user from social provider data.
     *
     * @param string $provider
     * @param object $socialUser
     * @return array
     */
    public function findOrCreateSocialUser(string $provider, object $socialUser): array
    {
        $socialIdField = "{$provider}_id";

        $user = User::where($socialIdField, $socialUser->getId())
            ->orWhere('email', $socialUser->getEmail())
            ->first();

        if (!$user) {
            $user = User::create([
                'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                'email' => $socialUser->getEmail(),
                'phone' => 'social_' . $socialUser->getId(), // Placeholder phone
                'role' => 'donor',
                $socialIdField => $socialUser->getId(),
            ]);
        } else {
            // Update social ID if not already set
            if (empty($user->$socialIdField)) {
                $user->$socialIdField = $socialUser->getId();
                $user->save();
            }
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user->load('foundation'),
            'token' => $token,
        ];
    }
}
