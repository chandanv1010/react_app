<?php
namespace App\Http\Controllers\Api\V1\User;
use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResource;
use Illuminate\Support\Facades\Lang;
use App\Http\Requests\Api\User\StoreRequest;
use App\Http\Requests\Api\User\UpdateRequest;
use App\Services\V1\Interfaces\User\UserServiceInterface as UserService;
use App\Http\Resources\User\UserResource;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller {

    private UserService $userService;

    public function __construct(
        UserService $userService
    ){
        $this->userService = $userService;
    }

    public function store(StoreRequest $request){
        $response = $this->userService->create($request);
        $resource = new UserResource($response);
        return ApiResource::ok($resource, Lang::get('messages.crud.success'), Response::HTTP_CREATED);
    }

    public function update(UpdateRequest $request, int $id){
        $response = $this->userService->update($request, $id);
        $resource = new UserResource($response);
        return ApiResource::ok($resource, Lang::get('messages.crud.success'), Response::HTTP_OK);
    }

}
