<?php

namespace App\Http\Controllers\API;

use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    //Raiseup
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'password' => ['required', Password::defaults()]
        ]);
        if ($validator->fails()) {
            return ApiResponse::sendResponse($validator->errors(), 422);
        }
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $logginUser = Auth::user();
            $data['token'] = $logginUser->createToken('logginUser')->plainTextToken;
            $data['name'] = $logginUser->name;
            $data['email'] = $logginUser->email;
            return ApiResponse::sendResponse($data, 200);
        }
        return ApiResponse::sendResponse('', 401, 'User doesnt have credentials');
    }
}
