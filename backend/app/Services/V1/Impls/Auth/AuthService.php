<?php
namespace App\Services\V1\Impls\Auth;
use App\Services\V1\Interfaces\Auth\AuthServiceInterface;
use App\Http\Requests\Api\Auth\LoginRequest;
use Dflydev\DotAccessData\Data;
use App\Enums\Common;
use Illuminate\Auth\AuthenticationException;
use App\Http\Resources\User\UserLoginResource;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use App\Repositories\V1\Auth\RefreshTokenRepository;
use App\Models\RefreshToken;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Lang;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Exceptions\SecurityException;
use App\Repositories\V1\User\UserRepository;
use Override;

class AuthService implements AuthServiceInterface {

    private string $accessToken;
    private string $refreshToken;
    private mixed $auth;

    private const ACCESS_TOKEN_TIME_TO_LIVE = 100;
    private const REFRESH_TOKEN_TIME_TO_LIVE = 7;
    private const ACCESS_TOKEN_AFTER_REFRESH_TOKEN_TIME_TO_LIVE = 15;
    private const REFRESH_TOKEN_COOKIE_NAME = 'refresh_token';

    private RefreshTokenRepository $refreshTokenRepo;
    private UserRepository $userRepo;

    public function __construct(
        RefreshTokenRepository  $refreshTokenRepo,
        UserRepository $userRepo
    ){
        $this->auth = auth(Common::API);
        $this->refreshTokenRepo = $refreshTokenRepo;
        $this->userRepo = $userRepo;
    }

    public function authenticate(LoginRequest $request): array{
        $credentials = $request->only(['email', 'password']);
        $this->auth->setTTL(self::ACCESS_TOKEN_TIME_TO_LIVE);
        $this->auth->claims(['guard' => Common::API]);
        if(!$this->accessToken = $this->auth->attempt($credentials)){
            throw new AuthenticationException(Lang::get('auth.failed'));
        }
        $this->createRefreshToken();
        return $this->getResponse();

    }

    public function createRefreshToken(): void {
        $payload = [
            'refresh_token' => Str::uuid(),
            'expires_at' => now()->addDays(self::REFRESH_TOKEN_TIME_TO_LIVE),
            'user_id' => $this->auth->user()->id,
        ];

        try {
            $result = $this->refreshTokenRepo->create($payload);
        } catch (\Throwable $th) {
            Log::error('Auth Error message', [
                'message' => "User ID: {$this->auth->user()->id } không thể khởi tạo Refresh Token",
            ]);
            throw new AuthenticationException('Đăng nhập không thành công');
        }

        $this->refreshToken = $payload['refresh_token'];
    }


    public function getResponse(): array{
        return [
            'data' => [
                'user' => new UserLoginResource($this->auth->user()),
                'accessToken' => $this->accessToken,
            ],
            'cookie' => Cookie::make(
                self::REFRESH_TOKEN_COOKIE_NAME,
                $this->refreshToken,
                self::REFRESH_TOKEN_TIME_TO_LIVE * 24 * 60,
                '/',
                null,
                false,
                true,
                false,
                'Lax'
            ),
        ];
    }

    public function getMe(){
        $user = $this->auth->user();
        return [
            'user' => new UserLoginResource($user)
        ];
    }

    public function refresh(Request $request){
        $refreshTokenCookie = $request->cookie(self::REFRESH_TOKEN_COOKIE_NAME);
        // Dựa vào thông tin token từ cookie gửi lên --> Phải lấy ra được 1 bản ghi phù hợp với giá trị gửi lên
        $refreshTokenDB = $this->refreshTokenRepo->findValidRefreshToken($refreshTokenCookie);
        // dd($refreshTokenDB);
        if(!$refreshTokenDB){
            throw new ModelNotFoundException(Lang::get('message.db.not_found'));
        }
        //Kiểm tra xem có bị sử dụng lại hay là không.
        if($this->checkRefreshTokenReUsed($refreshTokenDB)){
            $this->refreshTokenRepo->revokeAllUserRefreshToken($refreshTokenDB->user_id);
            throw new SecurityException(Lang::get('message.db.not_found'));
        }

        $refreshTokenDB->update(['was_used' => true]);
        $user = $this->userRepo->findById($refreshTokenDB->user_id);
        $this->auth->setTTL(self::ACCESS_TOKEN_AFTER_REFRESH_TOKEN_TIME_TO_LIVE);
        $this->auth->claims(['guard' => Common::API]);
        $this->accessToken = $this->auth->login($user);
        $this->createRefreshToken();
        return $this->getResponse();

    }

    private function checkRefreshTokenReUsed(RefreshToken $refreshTokenDB): bool {
        if($refreshTokenDB->was_used || $refreshTokenDB->is_revoked){
            Log::warning(Lang::get('message.db.refresh_token_used_detected'), [
                'refreshToken' => $refreshTokenDB->refresh_token,
                'user_id' => $refreshTokenDB->user_id,
                'id' => request()->ip()
            ]);
            return true;
        }
        return false;
    }

    #[Override]
    public function revokeRefreshToken(): void
    {
        $user = $this->auth->user();
        $this->refreshTokenRepo->revokeAllUserRefreshToken($user->id);
    }

}
/**
 * 1. AccessToken hết hạn
 * 2. AccessToklen ko đúng định dạng
 * 3. Không gửi AccessToken lên?
 *
 */


// thoi gian song cua refresh token la rat lau --> 7 -> 30 ngay

/**
 * Thời gian sống của accessToken: bao nhiêu là hợp lý
 *
 * ---> giả sử: 7 ngày
 * giả sử hệ thống là hệ thống liên quan đến tiền tài khoản:
 * ---> access 7 ngày --> truy cập 7 ngày --> access bị leak? --> 7 hacker --> thịt hết tiền luôn ---> cấp thời gian sống choa ccesstoken quá dài==> gây ra
 * vấn đề cực lớn liên quan đến bảo mật
 *
 * --> cấp 3 phút --> giảm thiểu rủi ro liên quan đến bị lộ --> gây cực lớn trải nghiệm của người dùng
 *
 * --> 3 phút thao tác --> 100 ô dữ liệu để nhập --> 90 ô --> save --> 5 phút --> quá 2 phút --> đá ra trang đăng nhập\
 * ---> đăng nhập lại --L>
 *
 *
 * GIẢI PHÁP GỌI LÀ REFRESH TOKEN:
 * T1: bạn cấp acessToken cực ngắn: 5 - > 7 phút
 *
 *
 */

// Request ---------> AccessToken (7) ----------------> Data
//  -------------------------------> HẾT HẠN (8) ---------> REFRESH TOKEN


//  giả sử  REQUEST ----------> HẾT HẠN (8) --> A PENDING
//            -------> GỬI NGẦM 1 request REFRESH TOKEN
//            ----------> endpoint: http://127.0.0.1:8000/api/v1/auth/refresh
//            ---> refresh token ---> 30 ngày --> ko được dùng để lấy dữ liệu hay thao tác trong hệ thống --> mà chỉ được dùng
//            để tạo ra 1 access token mới -->
//            hợp lkeje ---> tạo 1 access token (8 phút)
//            ---> REQUEST --> 8 phút mới --> SERVER --> A --> REeuqest

// COOKIE luwu ol trinh duyet ---> Javascript --> truy xuat duoc thong tin cua cookie do
/**
 *
 * COOKIE HTTP ONLY: LÀ 1 loại cookie không thể bị truy cập giá trị ở phía CLIENT--> Và chỉ có thể truy cập được ở phía server
 * COOOKIE là khu vực lưu trữ ở phía CLIENT --> ĐƯỢC LƯU THEO KIỂU CẶP KEY VALUE
 *
 * COOKIE - key: name --> tuan
 *
 * cookie ['name'] ===> tuan
 *
 *
 *  ---> 4a5ff89f-dde6-449d-9c2c-f640d94213ee --->
 *
 */
