<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ApiUser;
use Auth;

class ApiUserAuthController extends Controller
{
    function login(Request $request)
    {
        $postData = $request->all();
        $validation = \Validator::make($postData,[
            'client_id'=>'required',
            'client_secret'=>'required',
        ]);
        if($validation->fails()){
            return response()->json(['error'=>$validation->errors()],422);
        }

        if(Auth::guard('apiUser')->attempt(['client_id'=>$postData['client_id'],'password'=>$postData['client_secret']]))
        {
            $apiUser = Auth::guard('apiUser')->user();
            
            $token = $apiUser->createToken('Api_User_Token',['apiUser'])->plainTextToken;
            return response()->json(['access_token'=>$token,'expires_in'=>3600,'token_type'=>'Bearer']);
        }
        else
        {
            return response()->json(['error'=>'Invalid Credentials'],401);
        }
    }
}
