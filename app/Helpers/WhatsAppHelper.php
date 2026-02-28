<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppHelper
{
    public static function sendOtp($phone, $otp)
    {
        try {
            Http::post('http://localhost:3000/send_otp', [
                'phone' => $phone,
                'otp' => $otp
            ]);
        } catch (\Exception $e) {
            Log::error('WhatsApp send failed: '.$e->getMessage());
        }
    }
}