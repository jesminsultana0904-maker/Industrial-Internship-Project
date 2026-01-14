<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class uploadDocument extends Model
{
    use HasFactory;

    public $table='upload_document';

    protected $fillable= [
        'email',
        'pan',
        'cer_reg_com',
        'gst_cer',
        'con_li',
        'sup_li',
        'lab_li',
        'pass_photo',
        'pol_ver_report',
        'bank_sol_cer',
        'cast_cer',
        'aca_cer',
        'part_deed',
        'income_cer',
        'com_certificate',
        'dec_cer',
        'reg_epf',
        'machinery'

    ];

    public function getUser($email){
        $data = uploadDocument::where('email', $email)->get();
        return $data;
    }
}
