<?php
namespace App\Repositories\V1\Auth;
use App\Models\RefreshToken;

class RefreshTokenRepository {

    protected RefreshToken $model;

    public function __construct(
        RefreshToken $model
    ){
        $this->model = $model;
    }

    public function create(array $payload = []): RefreshToken{
        return $this->model->create($payload)->fresh();
    }

    public function findValidRefreshToken(string $refreshToken = ''): RefreshToken | null{
        return $this->model->where('refresh_token', $refreshToken)
        ->where('expires_at', '>', now())
        ->where('is_revoked', false)
        ->first();
    }

    public function revokeAllUserRefreshToken(int $userId = 0){
        return $this->model->where('user_id', $userId)->where('is_revoked', false)->update(['is_revoked' => true]);
    }

}
