<?php

namespace App\Repositories\Eloquent;
use App\Repositories\Contracts\UserRepositoryInterface;

use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
     public function create(array $data): User
     {
          return User::create($data);
     }
}
