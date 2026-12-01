<?php

namespace App\Http\Middleware;

use App\Http\Resources\ApiResource;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Lang;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Enums\Common;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            if(!$request->hasHeader('Authorization')){
                return ApiResource::message(false, Lang::get('message.authorization.not_found'), Response::HTTP_UNAUTHORIZED);
            }
            $payload = JWTAuth::parseToken()->getPayload();
            if($payload->get('guard') != Common::API){
                return ApiResource::message(false, Lang::get('message.authorization.invalid'), Response::HTTP_UNAUTHORIZED);
            }

            JwtAuth::parseToken()->authenticate();

        } catch (TokenInvalidException $th) {
            return ApiResource::message(false, Lang::get('message.authorization.invalid'), Response::HTTP_UNAUTHORIZED);
        } catch (TokenExpiredException $th) {
            return ApiResource::message(false, Lang::get('message.authorization.expired'), Response::HTTP_UNAUTHORIZED);
        } catch (\Throwable $th) {
            Log::error('JWT Middleware Error: ', [
                'message' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile(),
            ]);
            return ApiResource::message(false, Lang::get('message.server.error'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
        return $next($request);
    }
}
