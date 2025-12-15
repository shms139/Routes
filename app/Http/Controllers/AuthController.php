<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'username'=>['required'],//
            'lastname',
          //  'imageHisFile',
            'position',
            "mobile"=>['required','unique:users,mobile'],
            'password'=>['required']
        ],['mobile.unique'=> "Mobile is not unique"]// لتوضيح رسالة الخطأ للفلتر
                            );

      $user =  User::query()->create([
            'username' =>$request['username'],
          'lastname'=>$request["lastname"],
            'mobile'=>$request['mobile'],
            'password'=>$request['password'],
          'position'=>$request['position']
        ]);

        return response()////return $request=> usernam ,mobile and password only butreturn  $user =>will come all migrate of model ex: username , mobile  password and id and date
        ->json([
            'status'=>1,
            "date"=> $user ,
            "message"=> "user created successfuly"

        ]);
    }
    public function login (Request $request){
        $request->validate([
            "mobile"=>["required",'digits:10',"exists:users,mobile"],
            "password"=>["required"]
        ]);

        if(!Auth::attempt($request->only(['mobile','password']))){
            $message= "Mobile & Password does not match with our record.";
            return response()->json([
                "data"=>[],
                "status"=>0,
                "message"=>$message
            ],500);
        }

        $user = User::query()->where("mobile","=",$request["mobile"])->first();
        $token = $user->createToken("API TOKEN")->plainTextToken;
        $data=[];
        $data["user"]= $user;
        $data["token"]= $token;
        return// $user;
         response()->json([
            "data"=>[],
                "status"=>0,
                "data"=>$data,
                "message"=>'User logged in successfuly'
            ],200);

    }
    public function logout(){

        Auth::user()->currentAccessToken()->delete();// هون عم تقول له احذف التوكين لكن هي نال لأن بالراوت أنت ما حاطتها بقلب المدل وير يللي بدونها لن يقرأ التوكين
        return response()->json([
                "status"=> 1,
                "data"=>[],
                "message"=>"User logged out is successfuly"
        ]);
    }
}
