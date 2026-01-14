<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class RegisterController extends Controller
{
    public function create(){
        return view('include.register');
    }

    public function store(Request $request)
    {
        
        
        try{
            $input = $request->all();
            $request->validate([
                'email' => 'required|email|unique:users',
                're_password' => 'required|same:password',
            ]);
            User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password'=> Hash::make($input['password'])
            ]);

            return redirect('login');
        } 
        catch(\Illuminate\Database\QueryException $e){
            $errorCode = $e->errorInfo[1];
            if($errorCode == '1062'){
                return back()->with('error', 'email has been already used.Please use another email');
            }
            else {
                return back()->with('error', $e->getMessage());
            }
            

        }
    }

}
