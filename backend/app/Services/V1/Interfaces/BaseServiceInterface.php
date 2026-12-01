<?php
namespace App\Services\V1\Interfaces;
use Illuminate\Http\Request;

interface BaseServiceInterface {
    public function create(Request $request);
    public function update(Request $request, int $id);
}
