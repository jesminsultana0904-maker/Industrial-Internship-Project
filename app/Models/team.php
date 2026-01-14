<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class team extends Model
{
    use HasFactory;
    public $table='team';

    protected $fillable= [
        'team_name',
        'team_no',
        'team_email'
        
    ];
    public function getUser($email){
        $data = team::where('email', $email)->get();
        return $data;
    }
}
