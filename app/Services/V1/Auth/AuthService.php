<?php

namespace App\Services\V1\Auth;

use App\Contracts\V1\Auth\AuthServiceInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ResponseCodeHelper;
use App\Models\User;

class AuthService implements AuthServiceInterface
{
    /**
     * Handle user registration.
     * @param array $data
     * @return array
     */
    public function register(array $data): array
    {
        try {
            // Validate input data (you can use Form Requests for better validation)
            if (User::where('email', $data['email'])->exists()) {
                throw new \Exception('Email already exists.', 400);
            }

            // Create new user
            $user = User::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'phone_number' => $data['phone_number'] ?? null,
                'address' => $data['address'] ?? null,
                'user_type' => $data['user_type'] ?? 'agent',
            ]);

            // Generate token for the user
            // $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'status' => true,
                'message' => 'Registration successful.',
                'data' => $user,
            ];
        } catch (\Exception $e) {
            $errMsg = $e->getMessage() ?: 'Failed to complete registration.';
            throw new \Exception($errMsg, ResponseCodeHelper::getValidStatusCode($e));
        }
    }

    /**
     * Handle user login.
     * @param array $data
     * @return array
     */
    public function login(array $data): array
    {
        try {
            // Validate input data (you can use Form Requests for better validation)
            if (!Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {
                throw new \Exception('Invalid email or password.', 401);
            }

            $user = Auth::user();
            // Generate token for the user
            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'status' => true,
                'message' => 'Login successful.',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                    'token_type' => 'Bearer',
                ],
            ];
        } catch (\Exception $e) {
            $errMsg = $e->getMessage() ?: 'Failed to complete login.';
            throw new \Exception($errMsg, ResponseCodeHelper::getValidStatusCode($e));
        }
    }
}