<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tender extends Model
{
    use HasFactory;

    public $table='tender';

    protected $fillable= [
        'sec_name',
        'tender_id',
        'financial_year',
        'date',
        'des',
        'nit',
        'ten_doc',
        'dr1',
        'dr2',
        'ex_not1',
        'ex_not2',
        'ex_not3',
        'adden1',
        'adden2',
        'adden3',
        'adden4',
        'adden5',
        'corr1',
        'corr2',
        'corr3',
        'corr4',
        'corr5',
        'cancel'        
    ];
}
