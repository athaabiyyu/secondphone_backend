<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class AuthService
{
     private UserRepositoryInterface $userRepository;

     public function __construct(UserRepositoryInterface $userRepository)
     {
          $this->userRepository = $userRepository;
     }

     public function register(array $data): User
     {    
          $data['password'] = Hash::make($data['password']);
          return $this->userRepository->create($data);
     }
}
