<?php

namespace App\Contracts\V1\Auth;

interface AuthServiceInterface
{
    /**
     * Handle user registration.
     * @param array $data
     * @return array
     */
    public function register(array $data): array;

    /**
     * Handle user login.
     * @param array $data
     * @return array
     */
    public function login(array $data): array;
}