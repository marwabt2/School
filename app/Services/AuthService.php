<?php
namespace App\Services;

use App\Models\User;
use App\Helpers\OtpHelper;
use App\Helpers\WhatsAppHelper;

class AuthService
{
    public function sendOtp($phone)
    {
        $otp = OtpHelper::generate($phone);
        WhatsAppHelper::sendOtp($phone, $otp);
    }

    public function register($phone, $otp)
    {
        if (!OtpHelper::verify($phone, $otp)) {
            throw new \Exception('Invalid OTP');
        }

        $user = User::firstOrCreate(
            ['phone' => $phone],
            [
                'role' => 'user',
                'phone_verified_at' => now()
            ]
        );

        $token = $user->createToken('auth')->plainTextToken;

        return compact('user', 'token');
    }

    public function login($phone, $otp)
    {
        if (!OtpHelper::verify($phone, $otp)) {
            throw new \Exception('Invalid OTP');
        }

        $user = User::where('phone', $phone)->firstOrFail();

        $token = $user->createToken('auth')->plainTextToken;

        return compact('user', 'token');
    }

    public function logout($user)
    {
        $user->currentAccessToken()->delete();
    }
}