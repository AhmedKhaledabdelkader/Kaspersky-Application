<?php

namespace App\Http\Controllers\apis;

use App\Http\Controllers\Controller;
use App\Http\Resources\ResellerResource;
use App\Services\ResellerService;
use Illuminate\Http\Request;


class ResellerController extends Controller
{

    public ResellerService $resellerService ;

    public function __construct(ResellerService $resellerService) {

        $this->resellerService = $resellerService;
    }

    public function store(Request $request){

    
    $reseller=$this->resellerService->createReseller($request->all());

    return response()->json([
        'status' => 'success',
        'message' => 'Reseller created successfully',
        'result' => new ResellerResource($reseller)
    ], 201);

    }

        public function index()
        {
            $resellers = $this->resellerService->getAllResellers();
            return response()->json([
                'status' => 'success',
                'message' => 'Resellers retrieved successfully',
                'result' => ResellerResource::collection($resellers)
            ], 200);
        }


        public function update(Request $request, int $id)
        {
            $reseller = $this->resellerService->updateReseller($id, $request->all());

            if (!$reseller) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Reseller not found',
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Reseller updated successfully',
                'result' => new ResellerResource($reseller)
            ], 200);
        }




    public function destroy(int $id)
    {
        $deleted = $this->resellerService->deleteReseller($id);

        if (!$deleted) {
            return response()->json([
                'status' => 'error',
                'message' => 'Reseller not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Reseller deleted successfully',
        ], 200);
    }

    
}
