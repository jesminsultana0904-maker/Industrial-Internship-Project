<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use App\Models\profile;
use App\Models\project;
use App\Models\User;
use App\Models\app;
use App\Models\tender;

use App\Models\financial;
use App\Models\uploadDocument;
use Illuminate\Support\Facades\Auth;
use Hash;



class IndexController extends Controller
{
    public function index1(){
        $user_email = Auth::User()->email;
        if ($user_email != ""){
            //where
            $proj = project::where('email','=',$user_email)->get();
           
            return view('include.index1', compact('proj', 'user_email'));
            
        }else{
            return redirect('login');
        }
    }
    public function reg(){
        $user_email = Auth::User()->email;
        $profileModel = new profile;
        $userdata = $profileModel->getUser($user_email);
        if(count($userdata) == 0){
            $data = project::all();
            return view('include.index1', compact('data','user_email'));            
        }else{
            return redirect('post')->with('status','already registered');
        }
        return back();
    }


    public function profStore(Request $request)
    {   
       
        $profileModel = new profile;
        $userdata = $profileModel->getUser($request->email);
        if(count($userdata) == 0){
            
            $input = $request->all();
            
            $category = $input['category'];
            $input['category'] = implode(',',$category); 

            $reg_class = $input['reg_class'];
            $input['reg_class'] = implode(',',$reg_class); 

            $state = $input['state'];
            $input['state'] = implode(',',$state); 

            $dist = $input['district'];
            $input['district'] = implode(',',$dist); 

            $juri_esta = $input['juri_esta'];
            $input['juri_esta'] = implode(',',$juri_esta); 
            
            profile::create($input);
        }else{
            
           return back()->with('status', 'profile has been already created.');
        }
 

        
        return back()->with('status', 'Submitted successfully.');
    }

    
    public function projStore(Request $request)
    {

        $input = $request->all();
        
        
        $wo_autho = $input['wo_autho'];
        $input['wo_autho'] = implode(',',$wo_autho); 

        $st = $input['st'];
        $input['st'] = implode(',',$st); 

 
        project::create($input);

        return back()->with('status', 'Submitted successfully.');
    }

        
    public function docStore(Request $request)
    {

        $updocModel = new uploadDocument;
        $userdata = $updocModel->getUser($request->email);
        if(count($userdata) == 0){

            $input = $request->all();
            $n = $request->email;
            $new = $request->pan;
            $new1 = $request->cer_reg_com;
            $new2 = $request->gst_cer;
            $new3 = $request->con_li;
            $new4 = $request->sup_li;
            $new5 = $request->lab_li;
            $new6 = $request->pass_photo;
            $new7 = $request->pol_ver_report;
            $new8 = $request->bank_sol_cer;
            $new9 = $request->cast_cer;
            $new10 = $request->aca_cer;
            $new11 = $request->part_deed;
            $new12 = $request->income_cer;
            $new13 = $request->com_certificate;
            $new14 = $request->dec_cer;
            $new15 = $request->reg_epf;
            $new16 = $request->machinery;
            
            
            $name = $new->getClientOriginalName();
            $name1 = $new1->getClientOriginalName();
            $name2 = $new2->getClientOriginalName();
            $name3 = $new3->getClientOriginalName();
            $name4 = $new4->getClientOriginalName();
            $name5 = $new5->getClientOriginalName();
            $name6 = $new6->getClientOriginalName();
            $name7 = $new7->getClientOriginalName();
            $name8 = $new8->getClientOriginalName();
            $name9 = $new9->getClientOriginalName();
            $name10 = $new10->getClientOriginalName();
            $name11 = $new11->getClientOriginalName();
            $name12 = $new12->getClientOriginalName();
            $name13 = $new13->getClientOriginalName();
            $name14 = $new14->getClientOriginalName();
            $name15 = $new15->getClientOriginalName();
            $name16 = $new16->getClientOriginalName();


            $new->storeAs('public/images', $name);
            $new1->storeAs('public/images', $name1);
            $new2->storeAs('public/images', $name2);
            $new3->storeAs('public/images', $name3);
            $new4->storeAs('public/images', $name4);
            $new5->storeAs('public/images', $name5);
            $new6->storeAs('public/images', $name6);
            $new7->storeAs('public/images', $name7);
            $new8->storeAs('public/images', $name8);
            $new9->storeAs('public/images', $name9);
            $new10->storeAs('public/images', $name10);
            $new11->storeAs('public/images', $name11);
            $new12->storeAs('public/images', $name12);
            $new13->storeAs('public/images', $name13);
            $new14->storeAs('public/images', $name14);
            $new15->storeAs('public/images', $name15);
            $new16->storeAs('public/images', $name16);

              
            $updocModel = new uploadDocument;
            $updocModel->email = $n;
            $updocModel->pan = $name;
            $updocModel->cer_reg_com = $name1;
            $updocModel->gst_cer = $name2;
            $updocModel->con_li = $name3;
            $updocModel->sup_li = $name4;
            $updocModel->lab_li = $name5;
            $updocModel->pass_photo = $name6;
            $updocModel->pol_ver_report = $name7;
            $updocModel->bank_sol_cer = $name8;
            $updocModel->cast_cer = $name9;
            $updocModel->aca_cer = $name10;
            $updocModel->part_deed = $name11;
            $updocModel->income_cer = $name12;
            $updocModel->com_certificate = $name13;
            $updocModel->dec_cer = $name14;
            $updocModel->reg_epf = $name15;
            $updocModel->machinery = $name16;

            $updocModel->save();

            
        }else {
           return back()->with('status', 'Files has been already uploaded.');
        }

        return back()->with('status', 'Submitted successfully.');

    }

    public function decShow(){
        $user_email = Auth::User()->email;
        if ($user_email != ""){
            //where
            $user = profile::where('email','=',$user_email)->get();
            $proj = project::where('email','=',$user_email)->get();
            $up_doc = uploadDocument::where('email','=',$user_email)->get();
            $app = app::where('email','=',$user_email)->get();
            $finan = financial::where('email','=',$user_email)->get();

            if(count($user)==0){
            return redirect('profileError')->with('status','No profile has been created.');
            }
            if(count($up_doc)==0){
                return redirect('profileError')->with('status','No file has been uploaded.');
            }
            if(count($app)==0){
                return redirect('profileError')->with('status','No applicants detail has been submitted.');
            }
            if(count($finan)==0){
                return redirect('profileError')->with('status','No financial status has been submitted.');
            }
            return back()->with('status', 'Registration succesfully submitted!');
        }else{
            
        }
    }
    
    public function tender(){
        $tender = tender::all();
        $user_email = Auth::User()->email;
        return view('include.tender', compact('user_email', 'tender'));
        
    }
 
    public function application(){
        return view('include.application');
        
    }
    
    public function post(){
        $user_email = Auth::User()->email;
        return view('include.posts', compact('user_email'));
        
    }

    public function settings(){
        $user_email = Auth::User()->email;
        return view('include.settings', compact('user_email'));
        
    }

    public function setShow(Request $request){
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed'],
            

        ]);
        $current = Hash::check($request->current_password, Auth::User()->password);
        if($current){
           User::findOrFail(Auth::User()->id)->update([
               'password' => Hash::make($request->password),
           ]);
            return redirect()->back()->with('status', 'Password changed successfully');
        }else{
            return redirect()->back()->with('status', 'Password does not matched');
        }
        
    }

    public function tenderApply(){
        $user_email = Auth::User()->email;
        return view('include.tenderApply', compact('user_email'));
        
    }

    public function tenderApplyShow(Request $request){
        return back();
        
    }

    public function remove($id){
        $std = project::find($id);
        $std->delete();
        return redirect()->back()->with('status', "data deleted successfully");
        
    }
    public function index(){
        $user_email = Auth::User()->email;
        return view('include.index', compact('user_email'));
        
    }
    public function download($id){
        $data = tender::where('id',$id)->first();
        $filepath = storage_path("app/public/update/{$data->pan}");
       

        return \Response::download($filepath);

        
    }

    public function appStore(Request $request){
        $appModel = new app;
        $userdata = $appModel->getUser($request->email);
        if(count($userdata) == 0){
        $input = $request->all();
        
        
        $gender = $input['gender'];
        $input['gender'] = implode(',',$gender); 

        $caste = $input['caste'];
        $input['caste'] = implode(',',$caste); 

 
        app::create($input);
        }else {
            return back()->with('status', 'Files has been already uploaded.');
        }

        return back()->with('status', 'Submitted successfully.');
    }
    
    public function finanStore(Request $request){
        $finanModel = new financial;
        $userdata = $finanModel->getUser($request->email);
        if(count($userdata) == 0){
        $input = $request->all();
        
        financial::create($input);
        } else {
            return back()->with('status', 'Files has been already uploaded.');
        }

        return back()->with('status', 'Submitted successfully.');
    }


}
