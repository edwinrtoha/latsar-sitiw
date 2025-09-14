<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthApiController extends ApiController
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = $request->user();
            $permissions = $user->getAllPermissions()->pluck('name')->unique()->values()->all();
            $user = $user->createToken('authToken');
            $user->abilities = $permissions;

            return $this->response($request, [
                // request execept 'password' for security
                'tokenable' => $user->accessToken->tokenable,
                'abilities' => $permissions,
                'token' => $user->plainTextToken
            ], Response::HTTP_OK);
        }

        return $this->response($request, [], status:Response::HTTP_UNAUTHORIZED, errors: 'Not Authorized');
    }

    public function checktoken(Request $request)
    {
        if ($request->user()) {
            // get ability to access user data
            $user = $request->user();
            $permissions = $user->getAllPermissions()->pluck('name')->unique()->values()->all();
            $user = $user->currentAccessToken();
            // $user_ = User::with(['person'])->where('id', $user->tokenable_id)->first();
            $user->abilities = $permissions;
            $user['is_approved_kyc'] = $user->tokenable->person->is_approved_kyc;
            return $this->response($request, collect($user), Response::HTTP_OK);
        }

        return $this->response($request, [], status:Response::HTTP_UNAUTHORIZED, errors: 'Not Authorized');
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) {
            $permissions = $user->getAllPermissions()->pluck('name')->unique()->values()->all();
            $user = $user->currentAccessToken();
            $user->delete();
            $user->abilities = $permissions;
            return $this->response($request, $user, status:Response::HTTP_OK, message:'Successfully logged out');
        }
        return $this->response($request, [], status:Response::HTTP_UNAUTHORIZED, errors: 'Not Authorized');
    }
}