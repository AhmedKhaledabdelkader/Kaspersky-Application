<?php

namespace App\Repositories\Eloquents;

use App\Models\Reseller;
use App\Repositories\Contracts\ResellerRepositoryInterface;

class ResellerRepository implements ResellerRepositoryInterface
{
    
   
public Reseller $model ;

    public function __construct(Reseller $reseller) {
        $this->model = $reseller;
    }


public function create(array $data) 
{
    return $this->model->create($data);

}

public function getAll()
{
    return $this->model->latest()->get() ;
}


public function find(int $id) 
{
    return $this->model->find($id);


}

public function delete(int $id) 
{
    $reseller = $this->model->find($id);
    if ($reseller) {
        $reseller->delete();
        return true;
    }
    return false;


}

}