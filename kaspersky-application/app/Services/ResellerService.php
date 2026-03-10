<?php

namespace App\Services;

use App\Repositories\Contracts\ResellerRepositoryInterface;
use App\Traits\HandlesModelFields;

class ResellerService
{
    
    use HandlesModelFields ;


   public ResellerRepositoryInterface $resellerRepository;


    public function __construct(ResellerRepositoryInterface $resellerRepository) {
        $this->resellerRepository = $resellerRepository; 
}



public function createReseller(array $data) 
{
    return $this->resellerRepository->create($data);

}


public function getAllResellers()
{
    return $this->resellerRepository->getAll() ;
}


public function updateReseller(int $id, array $data)
{
    $reseller = $this->resellerRepository->find($id);

    if (!$reseller) {
        return null;
    }

    $oldStatus = $reseller->status;
    $oldEnv = $reseller->korm_environment;

    $this->SetsModelFields($reseller, $data, [
        'name',
        'type',
        'contact_person',
        'email',
        'phone',
        'tax_id',
        'address',
        'country',
        'status',
        'korm_environment',
        'notes',
    ]);

   
    if (isset($data['status']) && $data['status'] === 'active' && $oldStatus !== 'active') {

        $reseller->activated_at = now();
    }


    if (isset($data['korm_environment']) && $data['korm_environment'] === 'live' && $oldEnv !== 'live') {
        $reseller->went_live_at = now();
    }

    $reseller->save();

    return $reseller;
}

public function deleteReseller(int $id) 
{
    return $this->resellerRepository->delete($id);

}



}