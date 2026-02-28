<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Http\Requests\Auth\SendOtpRequest;
use App\Http\Requests\Auth\VerifyOtpRequest;
use App\Http\Resources\AuthResource;
use App\Http\Resources\UserResource;

class AuthController extends Controller
{
    public function __construct(private AuthService $service) {}

    public function sendOtp(SendOtpRequest $req)
    {
        $this->service->sendOtp($req->phone);
        return apiSuccess('OTP sent');
    }

    public function register(VerifyOtpRequest $req)
    {
        $data = $this->service->register($req->phone, $req->otp);
        return apiSuccess('Registered', new AuthResource($data));
    }

    public function login(VerifyOtpRequest $req)
    {
        $data = $this->service->login($req->phone, $req->otp);
        return apiSuccess('Logged in', new AuthResource($data));
    }

    public function profile(Request $req)
    {
        return apiSuccess('Profile', new UserResource($req->user()));
    }

    public function logout(Request $req)
    {
        $this->service->logout($req->user());
        return apiSuccess('Logged out');
    }
}