<?php
namespace App\Services\V1\Interfaces\Auth;
use App\Http\Requests\Api\Auth\LoginRequest;
use Illuminate\Http\Request;

interface AuthServiceInterface {
    public function authenticate(LoginRequest $request);
    public function getMe();
    public function refresh(Request $request);
    public function revokeRefreshToken();
}
