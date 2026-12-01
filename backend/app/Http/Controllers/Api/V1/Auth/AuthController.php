<?php
namespace App\Http\Controllers\Api\V1\Auth;
use App\Http\Controllers\Controller;
use App\Services\V1\Interfaces\Auth\AuthServiceInterface as AuthService;
use App\Http\Resources\ApiResource;
use Illuminate\Support\Facades\Lang;

class AuthController extends Controller {

    private AuthService $authService;

    public function __construct(
        AuthService $authService
    ){
        $this->authService = $authService;
    }

    public function me(){
        $response = $this->authService->getMe();
        return ApiResource::ok($response, Lang::get('message.request.success'));
    }



}
