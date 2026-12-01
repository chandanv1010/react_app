<?php
namespace App\Repositories\V1\User;
use App\Models\User;
use App\Repositories\V1\BaseRepository;

class UserRepository extends BaseRepository {

    public function __construct(
        User $model
    ){
        $this->model = $model;
    }

    /** Cần 1 phương thức cực kì phức tạp hoặc truy vấn dành riêng cho users | USer --> UserRepository */

}
