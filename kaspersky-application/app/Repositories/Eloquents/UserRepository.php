<?php

namespace App\Repositories\Eloquents;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{

       
public User $model ;

    public function __construct(User $user) {
        $this->model = $user;
    }


     public function create(array $data)
    {
      
        $user = $this->model->create($data);

        $user->syncRoles([$user->role]);

        return $user->load('reseller');
    }


      public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }


    public function findById(int $id)
    {
        return $this->model->find($id);
    }
    
}
