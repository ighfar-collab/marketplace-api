<?php

namespace App\Services;

use App\Repositories\Contracts\AuthRepositoryInterface;

class AuthService
{
    public function __construct(
        protected AuthRepositoryInterface $repository
    ) {
    }

    public function register(array $data)
    {
        return $this->repository->register($data);
    }

    public function login(array $credentials)
    {
        return $this->repository->login($credentials);
    }

    public function logout($user)
    {
        return $this->repository->logout($user);
    }

    public function profile($user)
    {
        return $this->repository->profile($user);
    }
}