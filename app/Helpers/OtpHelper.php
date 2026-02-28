<?php
namespace App\Helpers;

use App\Models\Otp;
use Carbon\Carbon;

class OtpHelper
{
    public static function generate($phone)
    {
        $code = rand(100000, 999999);

        Otp::updateOrCreate(
            ['phone' => $phone],
            [
                'code' => $code,
                'expires_at' => Carbon::now()->addMinutes(5)
            ]
        );

        return $code;
    }

    public static function verify($phone, $code)
    {
        $otp = Otp::where('phone', $phone)
            ->where('code', $code)
            ->first();

        if (!$otp || now()->gt($otp->expires_at)) {
            return false;
        }

        $otp->delete();
        return true;
    }
}