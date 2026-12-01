<?php
namespace App\Http\Controllers\Web\V1;
use App\Http\Controllers\WebController;

class HomeController extends WebController {


    public function index(){
        return view('frontend.home.index');
    }

}
