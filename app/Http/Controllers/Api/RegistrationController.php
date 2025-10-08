<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
     public function register(Request $request)
    {
        if(User::where('email',$request->email)->count() == 1)
       {
        return response()->json(['status' => 403, 'message' => 'Email Already Used.']);
       }   
           
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',           
           
            'password' => 'required|string|min:6',
            
        ]);
        if ($validator->fails())
        {
            return response(['errors'=>$validator->errors()->all()], 422);
        }
        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
      
        $user = User::create($input);
   
        $token = $user->createToken('auth:sanctum')->plainTextToken;
        $success['name'] =  $user->name;
   
        return response()->json([
                'message' => 'New User Registered',
                "data" => $user,
                "token" => $token
            ], 200);
   



    }
      public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            
            'email' => 'required|string|email|max:255',           
           
            'password' => 'required|string|min:6',
           
        ]);
        if ($validator->fails())
        {
            return response(['errors'=>$validator->errors()->all()], 422);
        }
        if($request->email)
        {
            if (auth()->attempt(['email' => $request->input('email') , 'password' => $request->input('password')])) {
                $user = auth()->user();
                $token = $user->createToken('auth:sanctum')->plainTextToken;
                // $userToken = $user->createToken()->accessToken;
                return response()->json([
                    'userDetails' => $user,
                    "token" => $token,
                    "message" => 'login successfuuly'
                    // 'access_token' => $userToken
                ], 200); 
            }
        }
       
        

            

}
public function generatePdf()
{
    
    $data = [
        'customer_name' => 'MR. ARFAN ALI',
        'account_details' => [
            'date' => '07/11/2024',
            'branch' => 'DUBAI MALL BRANCH',
            'currency' => 'UAE DIRHAM',
            'account_no' => '1015851695701',
            'iban' => 'AE66 0260 0010 1585 1695 701',
            'account_type' => 'Current Account',
        ],
        'transactions' => [
            [
                'date' => '07-06-2024',
                'description' => 'POS-PURCHASE<br>HARAM RESTAURANT CONFEC DUBAI:AE',
                'debits' => '60.00',
                'credits' => '-',
                'balance' => '35,288.63',
            ],
        ],
    ];
    $pdf = Pdf::loadView('Admin.pdf.test_gen', $data)
    ->setOptions([
        'defaultFont' => 'Amiri', // Set the default font to Amiri
        'isHtml5ParserEnabled' => true, // Ensure HTML5 elements are supported
        'isPhpEnabled' => true, // Enable PHP (if needed)
        'isHtml5ParserEnabled' => true, // Support for modern HTML5 elements
        'isJavascriptEnabled' => false, // Disable JavaScript for security
    ]);

// Optionally, you can set page size and orientation
$pdf->setPaper('A4', 'portrait'); // A4 paper in portrait mode

// Download the generated PDF
    // return view('Admin.pdf.test_gen');
    return $pdf->download('statement.pdf');
}
}
