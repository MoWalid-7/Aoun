<?php

namespace App\Services;

use App\Models\User;
use App\Models\Foundation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ForgotPasswordOtpMail;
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
                'location' => $data['location'] ?? null,
            ]);

            if ($data['role'] === 'foundation_admin') {
                Foundation::create([
                    'user_id' => $user->id,
                    'name' => $data['name'],
                    'type' => $data['type'],
                    'phone' => $data['phone'],
                    'location' => $data['location'],
                ]);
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

    /**
     * Send a password reset OTP to the user's email.
     *
     * @param string $email
     * @return void
     * @throws Exception
     */
    public function sendResetOtp(string $email): void
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            throw new Exception("User with this email does not exist.");
        }

        // Generate 6-digit OTP
        $otp = (string) random_int(100000, 999999);

        // Save to password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($otp),
                'created_at' => now()
            ]
        );

        // Send Email
        Mail::to($email)->send(new ForgotPasswordOtpMail($otp));
    }

    /**
     * Reset the user's password using the OTP.
     *
     * @param string $email
     * @param string $otp
     * @param string $password
     * @return void
     * @throws Exception
     */
    public function resetPassword(string $email, string $otp, string $password): void
    {
        $resetRecord = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$resetRecord) {
            throw new Exception("Invalid or expired OTP.");
        }

        if (!Hash::check($otp, $resetRecord->token)) {
            throw new Exception("Invalid OTP.");
        }

        // Check expiration (15 minutes)
        if (now()->diffInMinutes($resetRecord->created_at) > 15) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            throw new Exception("OTP has expired.");
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            throw new Exception("User not found.");
        }

        // Update password
        $user->password = Hash::make($password);
        $user->save();

        // Delete the token
        DB::table('password_reset_tokens')->where('email', $email)->delete();
    }
}
