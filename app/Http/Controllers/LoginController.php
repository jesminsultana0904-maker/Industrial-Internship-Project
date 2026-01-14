<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;


class LoginController extends Controller
{
    public function index()
    {
        return view('include.login');

    }

    public function f_pass()
    {
        return view('include.fogot_password');

    }

    
    public function check(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        if(Auth::attempt($request->only('email', 'password')))
        {
           
            if(Auth::User()->is_admin == 1)
            {
                return redirect('adminticket');
            }
            else
            {
                return redirect('index1');
            }

        }else {
            return back()->with('status', 'username and password is invalid.');
        }

    }

    public function f_passStore(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists::users, email',

        ]);
        $token = Str::random(64);
        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' =>$token,
            'created_at' => Carbon::now(),
        ]);

        $action_link = route('R_pass',['token'=>$token, 'email'=>$request->email]);
        $body = "we received a request to reset the password </b>your app name </b> account associated with ".$request->email." 
        You can reset your password by clciking the link below";

        Mail::send('include.email-forgot',['action_link'=>$action_link, 'body'=>$body], function($message) use ($request){

            $message->to($request->email)
                    ->subject('Reset Password');
    });
        return back()->with('success', 'we have emailed your password reset link');

    }

    public function R_pass($token)
    {
        return view('include.recover-password', compact('token'));

    }

    public function R_passStore(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users',
            'password' =>'required|confirmed',
            'password_confirmation' =>'required'
        ]);
        $updatePassword = DB::table('password_resets')
             ->where([
                'email' => $request->email,
                'token' => $request->token
             ])->first();
        if(!$updatePassword){
            return redirect()->to(route('R_pass'))->with('error', 'Invalid');
        }
        User::where('email', $request->email)->update(['password' => Hash::make($request->password)]);

        DB::table('password_resets')->where(['email' => $request->email])->delete();

        return redirect()->to(route('login'))->with('success', 'password changed succesfully');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('login');

    }


     
}
