<?php
namespace App\Http\Controllers\Api\V1\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Resources\ApiResource;
use App\Services\V1\Interfaces\Auth\AuthServiceInterface as AuthService;
use Illuminate\Support\Facades\Lang;
use Illuminate\Http\Request;
use App\Enums\Common;


class LoginController extends Controller {

    private AuthService $authService;
    private mixed $auth;

    public function __construct(
        AuthService $authService
    ){
        $this->authService = $authService;
        $this->auth = auth(Common::API);

    }

    public function login(LoginRequest $request){
        $response = $this->authService->authenticate($request);
        return ApiResource::ok($response['data'], Lang::get('message.request.success'))->withCookie($response['cookie']);
    }

    public function refresh(Request $request){
        $response = $this->authService->refresh($request);
        return ApiResource::ok($response['data'], Lang::get('message.request.success'))->withCookie($response['cookie']);
    }

    public function logout(){
        $this->authService->revokeRefreshToken();
        $this->auth->logout();
        return ApiResource::message(true, Lang::get('message.authorization.logout_success'));
    }

}

// ---> laay access token --> refresh token cu
/**
 * AccesssToekn hết hạn --> anh cần phải refresh để lấy accessToken mới --> Trả về AccessToken mới --> RefreshToken mới
 *
 *
 */
