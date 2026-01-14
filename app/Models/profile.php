<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class profile extends Model
{
    use HasFactory;

    public $table='profile';

    protected $fillable= [
        'category',
        'com_name',
        'reg_class',
        'esta_date',
        'add_lin1',
        'state',
        'add_line2',
        'district',
        'pin_code',
        'juri_esta',
        'contact',
        'email',
        'pan',
        'gstin',
        'con_license_no',
        'con_license_issue_date',
        'con_li_val',
        'con_li_iss_by',
        'sup_li_no',
        'sup_li_issue_date',
        'sup_li_val_upto',
        'sup_li_issued_by',
        'lab_li_no',
        'lab_li_issue_date',
        'lab_li_val_upto',
        'lab_li_issued_by'
    ];

    public function getUser($email){
        $data = profile::where('email', $email)->get();
        return $data;
    }

    protected $appands = ['Project'];
    public function getProjectAttribute(){
        $da = profile::where('email', $this->email)->first();
        return $da;
    }

    
}
