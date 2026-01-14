<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\profile;
use App\Models\project;
use App\Models\app;
use App\Models\financial;
use App\Models\uploadDocument;



class myProfileController extends Controller
{
    // public function my_profile(Request $request){
    //         $search = $request['search'] ?? "";
    //         if ($search != ""){
    //            //where
    //            $user = profile::where('email','=',$search)->get();
    //            if(!$user){
    //             return redirect()->back()->with('error','invalid email');
    //            }
               
    //            $edit = profile::all();
    //            $data = compact('user', 'search', 'edit');
    //            return view('include.profileEdit')->with($data);
               
    //         }else{
                
    //         }
            
    //         $user = profile::all();
    //         $data = compact('user', 'search');
    //         return view('include.my_profile')->with($data);
  
    // }
    public function profileError(){
        $user_email = Auth::User()->email;
        return view('include.profileError', compact('user_email'));
        
    }
    
    public function my_profile(){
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
            
            $edit = profile::all();
            
            return view('include.search_data', compact('user','proj','up_doc','finan','app','user_email'));
            
        }else{
            
        }
        $edit = profile::all();
        return view('include.search_data', compact('user', 'user_email', 'edit'));
        
    }

    public function editShow(){
        $user_email = Auth::User()->email;
        if ($user_email != ""){
            //where
            $user = profile::where('email','=',$user_email)->get();
            if(!$user){
            return redirect()->back()->with('error','invalid email');
            }
            
            $edit = profile::all();
            return view('include.profileEdit', compact('user', 'user_email'));
            
        }else{
            
        }
    }

    public function doc_edit(){
        $user_email = Auth::User()->email;
        if ($user_email != ""){
            //where
            $up_doc = uploadDocument::where('email','=',$user_email)->get();

            if(!$up_doc){
            return redirect()->back()->with('error','invalid email');
            }
            
            $edit = profile::all();
            return view('include.documentEdit', compact( 'up_doc','user_email'));
            
        }else{
            
        }
    }

    public function app_edit(){
        $user_email = Auth::User()->email;
        if ($user_email != ""){
            //where
            $app = app::where('email','=',$user_email)->get();

            if(!$app){
            return redirect()->back()->with('error','invalid email');
            }
            
            $edit = app::all();
            return view('include.appEdit', compact( 'app','user_email'));
            
        }else{
            
        }
    }

    public function financial_edit(){
        $user_email = Auth::User()->email;
        if ($user_email != ""){
            //where
            $finan = financial::where('email','=',$user_email)->get();

            if(!$finan){
            return redirect()->back()->with('error','invalid email');
            }
            
            $edit = financial::all();
            return view('include.financialEdit', compact( 'finan','user_email'));
            
        }else{
            
        }
    }

    public function projeditShow(){
        $user_email = Auth::User()->email;
        if ($user_email != ""){
            //where
            $user = project::where('email','=',$user_email)->get();
           
            if(!$user){
            return redirect()->back()->with('error','invalid email');
            }
            
            $edit = profile::all();
            return view('include.projectEdit', compact('user', 'user_email'));
            
        }else{
            
        }
    }

    public function updateShow(Request $request, $email){ 


        $user = profile::find($email);
     
        $user->com_name = $request->input('com_name');
        $user->add_lin1 = $request->input('add_lin1'); 
        $user->add_line2 = $request->input('add_line2');
        $user->state = $request->input('state');
        $user->district = $request->input('district');

        $user->contact = $request->input('contact');
 
        $user->con_li_iss_by = $request->input('con_li_iss_by');

        $user->sup_li_issued_by = $request->input('sup_li_issued_by');

        $user->lab_li_issued_by = $request->input('lab_li_issued_by');
        $user->update();
        
        
        return redirect('my_profile')->with('status', 'data updated successfully.');
    }

    public function updateDoc(Request $request, $email){ 


        $doc = uploadDocument::find($email);

        $input = $request->all();
        $doc1 = $request->pan->getClientOriginalName();
        $doc2 = $request->cer_reg_com->getClientOriginalName(); 
        $doc3 = $request->gst_cer->getClientOriginalName();
        $doc4 = $request->con_li->getClientOriginalName();
        $doc5 = $request->sup_li->getClientOriginalName();
        $doc6 = $request->lab_li->getClientOriginalName();
        $doc7 = $request->pass_photo->getClientOriginalName();
        $doc8 = $request->pol_ver_report->getClientOriginalName();
        $doc9 = $request->bank_sol_cer->getClientOriginalName();
        $doc10 = $request->cast_cer->getClientOriginalName();
        $doc11 = $request->aca_cer->getClientOriginalName();
        $doc12 = $request->part_deed->getClientOriginalName();
        $doc13 = $request->income_cer->getClientOriginalName();
        $doc14 = $request->com_certificate->getClientOriginalName();
        $doc15 = $request->dec_cer->getClientOriginalName();
        $doc16 = $request->reg_epf->getClientOriginalName();
        $doc17 = $request->machinery->getClientOriginalName();

        // $nm = $doc1->getClientOriginalName();
        // $nm1 = $doc2->getClientOriginalName();
        // $nm2 = $doc3->getClientOriginalName();
        // $nm3 = $doc4->getClientOriginalName();
        // $nm4 = $doc5->getClientOriginalName();
        // $nm5 = $doc6->getClientOriginalName();
        // $nm6 = $doc7->getClientOriginalName();
        // $nm7 = $doc8->getClientOriginalName();
        // $nm8 = $doc9->getClientOriginalName();
        // $nm9 = $doc10->getClientOriginalName();
        // $nm10 = $doc11->getClientOriginalName();
        // $nm11 = $doc12->getClientOriginalName();
        // $nm12 = $doc13->getClientOriginalName();
        // $nm13 = $doc14->getClientOriginalName();
        // $nm14 = $doc15->getClientOriginalName();
        // $nm15 = $doc16->getClientOriginalName();
        // $nm16 = $doc17->getClientOriginalName();


        // $doc1->storeAs('public/update', $nm);
        // $doc2->storeAs('public/update', $nm1);
        // $doc3->storeAs('public/update', $nm2);
        // $doc4->storeAs('public/update', $nm3);
        // $doc5->storeAs('public/update', $nm4);
        // $doc6->storeAs('public/update', $nm5);
        // $doc7->storeAs('public/update', $nm6);
        // $doc8->storeAs('public/update', $nm7);
        // $doc9->storeAs('public/update', $nm8);
        // $doc10->storeAs('public/update', $nm9);
        // $doc11->storeAs('public/update', $nm10);
        // $doc12->storeAs('public/update', $nm11);
        // $doc13->storeAs('public/update', $nm12);
        // $doc14->storeAs('public/update', $nm13);
        // $doc15->storeAs('public/update', $nm14);
        // $doc16->storeAs('public/update', $nm15);
        // $doc17->storeAs('public/update', $nm16);

        
        
        
        $doc->pan = $doc1;
        $doc->cer_reg_com = $doc2;
        $doc->gst_cer = $doc3;
        $doc->con_li = $doc4;
        $doc->sup_li = $doc5;
        $doc->lab_li = $doc6;
        $doc->pass_photo = $doc7;
        $doc->pol_ver_report = $doc8;
        $doc->bank_sol_cer = $doc9;
        $doc->cast_cer = $doc10;
        $doc->aca_cer = $doc11;
        $doc->part_deed = $doc12;
        $doc->income_cer = $doc13;
        $doc->com_certificate = $doc14;
        $doc->dec_cer = $doc15;
        $doc->reg_epf = $doc16;
        $doc->machinery = $doc17;

        $doc->update();
        
        return redirect('my_profile')->with('status', 'data updated successfully.');
    }
    
    public function updateApp(Request $request, $email){ 


        $user = app::find($email);
     
        $user->app_name = $request->input('app_name');
        $user->ed_q = $request->input('ed_q'); 
        $user->gender = $request->input('gender');
        $user->caste = $request->input('caste');
        $user->mobile = $request->input('mobile');

        $user->email = $request->input('email');
        $user->team_name = $request->input('team_name');
        $user->team_no = $request->input('team_no');
        $user->team_email = $request->input('team_email');
 
        $user->man_pow_st = $request->input('man_pow_st');


        $user->update();
        
        
        return redirect('my_profile')->with('status', 'data updated successfully.');
    }

    public function updatefinancial(Request $request, $email){ 


        $user = financial::find($email);
     
        $user->year1 = $request->input('year1');
        $user->year2 = $request->input('year2'); 
        $user->year3 = $request->input('year3');
        $user->year4 = $request->input('year4');
        $user->year5 = $request->input('year5');

        $user->avg = $request->input('avg');
 
        $user->update();
        
        
        return redirect('my_profile')->with('status', 'data updated successfully.');
    }
    
    public function profile1(){
        $user_email = Auth::User()->email;
        $data = project::all();
        return view('include.profile1',compact('data','user_email'));
    }



    // public function updateShow($id){

    //     $result = profile::find(session()->get('id'));
    //     return view('include.my_profile', compact('result', 'id'));
    // }

    
    // public function updateShow(Request $request)
    // {
    //     $result = profile::findOrFail(session()->get('id'));
    //     $result->email = $request->get['email'];

    //     if($result->save()){
    //         return back();
    //     }
    // }
}
