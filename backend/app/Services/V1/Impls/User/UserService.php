<?php
namespace App\Services\V1\Impls\User;
use App\Services\V1\Interfaces\User\UserServiceInterface;
use App\Repositories\V1\User\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Services\V1\Impls\BaseService;
use Illuminate\Database\Eloquent\Model;
use Override;

class UserService extends BaseService  implements  UserServiceInterface{

    /**
     * @var UserRepository
     */
    protected mixed $repo;

    /**
     * PHPDOC
     * @var User
     */
    protected Model $model;

    public function __construct(
        UserRepository $repo
    ){
        $this->repo = $repo;
    }



}

