<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class financial extends Model
{
    use HasFactory;

    public $table='financial';

    protected $fillable= [
        'email',
        'year1',
        'year2',
        'year3',
        'year4',
        'year5',
        'avg'
        
    ];
    public function getUser($email){
        $data = financial::where('email', $email)->get();
        return $data;
    }
}
