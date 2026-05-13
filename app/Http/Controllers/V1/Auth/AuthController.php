<?php

namespace App\Http\Controllers\V1\Auth;

use App\Http\Controllers\Controller;
use App\Handlers\GlobalErrorHandler;
use Illuminate\Http\Request;
use App\Traits\Response;

class AuthController extends Controller
{

    /**
     * Authenticate a user and generate a token for them.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        return GlobalErrorHandler::handle(function () use ($request) {
            $userData = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string|min:6',
            ]);

            // $data = $this->authService->login($userData);
            $data = ['data'=> ['name' => 'John Doe', 'email' => $userData['email']]];

            return Response::success(200, 'Login successful', $data['data']);
        }, 'Login Error');
    }
}
