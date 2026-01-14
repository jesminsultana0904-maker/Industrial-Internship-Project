<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\tender;
use App\Models\admin;


class adminController extends Controller
{
    public function adminlogin(){
        return view('admin.adminlogin');
    }

    public function adminloginShow(Request $request){
       
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        $email = $request->email;
        $password = $request->password;


        if(admin::where('email', 'password', $email, $password))
        {
 
           return redirect('/adminticket');

        }else {
            return back()->with('status', 'username and password is invalid.');
        }
    }

    public function adminticket(){
        return view('admin.ticket');
    }
    public function adminallot_ticket() {
        $tender = tender::all();
        return view('admin.allot_tender', compact('tender'));
        
    }
    public function adminticketStor(Request $request){
        $input = $request->all();
        
        $sec_name = $input['sec_name'];
        $input['sec_name'] = implode(',',$sec_name); 
        
        $sec_name = $input['sec_name'];
        $tender_id = $request->tender_id;
        $financial_year = $request->financial_year;
        $date = $request->date;
        $des = $request->des;
        $file1 = $request->nit;
        $file2 = $request->ten_doc;
        $file3 = $request->dr1;
        $file4 = $request->dr2;
        $file5 = $request->ex_not1;
        $file6 = $request->ex_not2;
        $file7 = $request->ex_not3;
        $file8 = $request->adden1;
        $file9 = $request->adden2;
        $file10 = $request->adden3;
        $file11= $request->adden4;
        $file12 = $request->adden5;
        $file13 = $request->corr1;
        $file14 = $request->corr2;
        $file15 = $request->corr3;
        $file16 = $request->corr4;
        $file17 = $request->corr5;
        $file18 = $request->cancel;

        $name1 = $file1->getClientOriginalName();
        $name2 = $file2->getClientOriginalName();
        $name3 = $file3->getClientOriginalName();
        $name4 = $file4->getClientOriginalName();
        $name5 = $file5->getClientOriginalName();
        $name6 = $file6->getClientOriginalName();
        $name7 = $file7->getClientOriginalName();
        $name8 = $file8->getClientOriginalName();
        $name9 = $file9->getClientOriginalName();
        $name10 = $file10->getClientOriginalName();
        $name11 = $file11->getClientOriginalName();
        $name12 = $file12->getClientOriginalName();
        $name13 = $file13->getClientOriginalName();
        $name14 = $file14->getClientOriginalName();
        $name15 = $file15->getClientOriginalName();
        $name16 = $file16->getClientOriginalName();
        $name17 = $file17->getClientOriginalName();
        $name18 = $file18->getClientOriginalName();

        $file1->storeAs('public/update', $name1);
        $file2->storeAs('public/update', $name2);
        $file3->storeAs('public/update', $name3);
        $file4->storeAs('public/update', $name4);
        $file5->storeAs('public/update', $name5);
        $file6->storeAs('public/update', $name6);
        $file7->storeAs('public/update', $name7);
        $file8->storeAs('public/update', $name8);
        $file9->storeAs('public/update', $name9);
        $file10->storeAs('public/update', $name10);
        $file11->storeAs('public/update', $name11);
        $file12->storeAs('public/update', $name12);
        $file13->storeAs('public/update', $name13);
        $file14->storeAs('public/update', $name14);
        $file15->storeAs('public/update', $name15);
        $file16->storeAs('public/update', $name16);
        $file17->storeAs('public/update', $name17);
        $file18->storeAs('public/update', $name18);

        $ten = new tender;
        $ten->sec_name = $sec_name;
        $ten->tender_id = $tender_id;
        $ten->financial_year = $financial_year;
        $ten->date = $date;
        $ten->des = $des;
        $ten->nit = $name1;
        $ten->ten_doc = $name2;
        $ten->dr1 = $name3;
        $ten->dr2 = $name4;
        $ten->ex_not1 = $name5;
        $ten->ex_not2 = $name6;
        $ten->ex_not3 = $name7;
        $ten->adden1 = $name8;
        $ten->adden2 = $name9;
        $ten->adden3 = $name10;
        $ten->adden4 = $name11;
        $ten->adden5 = $name12;
        $ten->corr1 = $name13;
        $ten->corr2 = $name14;
        $ten->corr3 = $name15;
        $ten->corr4 = $name16;
        $ten->corr5 = $name17;
        $ten->cancel = $name18;

        $ten->save();
        
        return back()->with('status', 'Tender uploaded successfully.');
    }

    public function download($id){
        $data = tender::where('id',$id)->first();
        $filepath = storage_path("app/public/update/{$data->nit}");


        return \Response::download($filepath);
    }
    
    public function tendownload($id){
        $data = tender::where('id',$id)->first();
       
        $filepath1 = storage_path("app/public/update/{$data->ten_doc}");

        return \Response::download($filepath1);

        
    }
    public function dr1download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath2 = storage_path("app/public/update/{$data->dr1}");

        return \Response::download($filepath2);

        
    }
    public function dr2download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath3 = storage_path("app/public/update/{$data->dr2}");

        return \Response::download($filepath3);

        
    }
    public function ex_not1download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath4 = storage_path("app/public/update/{$data->ex_not1}");

        return \Response::download($filepath4);

        
    }
    public function ex_not2download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath5 = storage_path("app/public/update/{$data->ex_not2}");

        return \Response::download($filepath5);

        
    }
    public function ex_not3download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath6 = storage_path("app/public/update/{$data->ex_not3}");

        return \Response::download($filepath6);

        
    }
    public function adden1download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath7 = storage_path("app/public/update/{$data->adden1}");

        return \Response::download($filepath7);

        
    }
    public function adden2download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath8 = storage_path("app/public/update/{$data->adden2}");

        return \Response::download($filepath8);

        
    }
    public function adden3download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath9 = storage_path("app/public/update/{$data->adden3}");

        return \Response::download($filepath9);

        
    }
    public function adden4download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath10 = storage_path("app/public/update/{$data->adden4}");

        return \Response::download($filepath10);

        
    }
    public function adden5download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath11 = storage_path("app/public/update/{$data->adden5}");

        return \Response::download($filepath11);

        
    }

    public function corr1download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath12 = storage_path("app/public/update/{$data->corr1}");

        return \Response::download($filepath12);

        
    }    
    public function corr2download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath13 = storage_path("app/public/update/{$data->corr2}");

        return \Response::download($filepath13);

        
    }
    public function corr3download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath14 = storage_path("app/public/update/{$data->corr3}");

        return \Response::download($filepath14);

        
    }
    public function corr4download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath15 = storage_path("app/public/update/{$data->corr4}");

        return \Response::download($filepath15);

        
    }
    public function corr5download($id){
        $data = tender::where('id',$id)->first();
       
        $filepath16 = storage_path("app/public/update/{$data->corr5}");

        return \Response::download($filepath16);

        
    }
    public function canceldownload($id){
        $data = tender::where('id',$id)->first();
       
        $filepath17 = storage_path("app/public/update/{$data->cancel}");

        return \Response::download($filepath17);

        
    }

    public function removetender($id){
        $std = tender::find($id);
        $std->delete();
        return back()->with('status', "data deleted successfully");
        
    }

    public function adminlogout()
    {
        Auth::logout();
        return redirect('login');

    }
}
