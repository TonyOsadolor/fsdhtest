<?php

namespace App\Http\Controllers\V1\Auth;

use App\Contracts\V1\Auth\AuthServiceInterface;
use App\Http\Requests\V1\Auth\RegisterRequest;
use App\Http\Requests\V1\Auth\LoginRequest;
use App\Http\Controllers\Controller;
use App\Handlers\GlobalErrorHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Traits\Response;

class AuthController extends Controller
{
    protected AuthServiceInterface $authService;

    public function __construct(AuthServiceInterface $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Register a new user and return their details.
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function register(RegisterRequest $request)
    {
        return GlobalErrorHandler::handle(function () use ($request) {
            $userData = $request->validated();

            $register = $this->authService->register($userData);

            return Response::success(201, $register['message'], $register['data']);
        }, 'Registration Error');
    }

    /**
     * Authenticate a user and generate a token for them.
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request)
    {
        return GlobalErrorHandler::handle(function () use ($request) {
            $userData = $request->validated();

            $login = $this->authService->login($userData);

            return Response::success(200, $login['message'], $login['data']);
        }, 'Login Error');
    }
}
