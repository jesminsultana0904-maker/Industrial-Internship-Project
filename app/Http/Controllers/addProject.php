<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\project;

class addProject extends Controller
{
    public function projStore(Request $request)
    {
        $input = $request->all();
        
        $wo_autho = $input['wo_autho'];
        $input['wo_autho'] = implode(',',$wo_autho); 

        $st = $input['st'];
        $input['st'] = implode(',',$st); 

 
        project::create($input);

        return redirect()->back();
    }

    public function proj(){
        return view('include.project');
    }

    public function projShow(){
        $data = project::all();
        return view('include.project', ['data' => $data]);
    }
    
}
