<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Carbon\Carbon;
// use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Mail;

class ForgetPasswordController extends Controller
{
    public function forgetPassword(Request $request)
    {
        try {
            $user = User::where('email', $request->email)->get();
          
            if (count($user) > 0) {
              
                $token = Str::Random(40);
                $otp =random_int(100000, 999999);
           
                $domain = URL::to('/');
                $url = $domain . '/reset-password?token=' . $token;
                $data['url'] = $url;
                $data['email'] = $request->email;
                $data['title'] = 'Password reset';
                $data['otp'] = $otp;
               
               
                $data['body'] = 'Please click the link below to reset password';
                Mail::send('Api.forgetpasswordmail', ['data' => $data], function ($message) use ($data) {
                    $message->to($data['email'])->subject($data['title']);
                });
                
                $datetime = Carbon::now()->format('Y-m-d H:i:s');
              PasswordReset::updateOrCreate(
                    ['email' => $request->email],
                    [
                        'email' => $request->email,
                        'token' => $token,
                        'otp' => $otp,
                        'created_at' => $datetime,


                    ]

                );
               
                $taketoken=User::where('email',$request->email)->first();
                $taketoken->remember_token=$token;
             
         
                $taketoken->update();
              
                return response()->json(['success' => true, 'msg' => "Please check your email to reset your password",'otp'=>$otp,'token'=>$token]);
            } else {
                return response()->json(['success' => false, 'msg' => "User not found"]);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'msg' => $e->getMessage()]);
        }
    }
    public function resetpasswordload(Request $request)
    {
      
        $resetData = PasswordReset::where('token', $request->token)->first();
       
        if (isset($request->token)) {
            if($request->token == $resetData->token)
            {
                $user = User::where('remember_token',$resetData->token)->first();           
              
                return response()->json(['success' => true,'id'=>$user->id],200);
     
            }
        else{
            return response()->json(['message' => "invalid token"]);
        }
            // $user = User::where('email',$resetData->email)->first();
           
   
        } else {
            return response()->json(['status'=>'406','warning' => "token is required"],406);
        }
    }
    public function resetpassword(Request $request)
    {
        $this->validate($request, [
            'password' => 'required|string|min:6',
            'id' => 'required'
        ]);
      
    
        $user = User::find($request->id);
    
        $user->password = bcrypt($request->password);
        $user->remember_token="";
        $user->save();
    
        PasswordReset::where('email',$user->email)->delete();

        return response()->json(['message' => "your password has been reset"]);  
    }
}
