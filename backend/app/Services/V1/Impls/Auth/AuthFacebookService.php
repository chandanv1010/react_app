<?php
namespace App\Services\V1\Impls\Auth;
use App\Services\V1\Interfaces\Auth\AuthServiceInterface;

class AuthFacebookService implements AuthServiceInterface {

    public function authenticate(){
        echo 'facebook service';die();
    }

}
