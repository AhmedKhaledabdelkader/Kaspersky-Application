<?php

namespace App\Repositories\Contracts;

interface ResellerRepositoryInterface
{

    public function create(array $data) ;

    public function getAll() ;

    public function find(int $id) ;

    public function delete(int $id) ;
    
}
