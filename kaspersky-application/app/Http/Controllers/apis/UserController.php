<?php

namespace App\Http\Controllers\apis;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\Request;



class UserController extends Controller
{
    
     public UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
        
    }

    public function store(Request $request)
    {
        $user = $this->userService->createUser($request->all());

        
        return response()->json([
            'status' => 'success',
            'message' => 'User created successfully',
            'result' => new UserResource($user)
        ], 201);


    }




   public function verify($id, $hash)
    {
        return $this->userService->verify($id, $hash);
    }




    public function login(Request $request){


  $result = $this->userService->authenticateUser($request->all());


    
 if (is_array($result)) {

    return response()->json([

            'status' => 'success',
            'message' => 'User login successfully',
            'data' => [
                'user' => [
                    'id' => $result['user']['id'],
                    'email' => $result['user']['email'],
                ],
                'token' => $result['token'],
                'token_type' => 'Bearer'
    ]
], 200);

            }

            return response()->json([
                'status' => 'error',
                'message' => $result,
            ], 401);



    

    }




    
}
