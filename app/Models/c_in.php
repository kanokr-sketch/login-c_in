<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class c_in extends Model
{
    use HasFactory;

    protected $table = 'c_in';

    protected $fillable = ['a_e_id', 'check_in', 'check_out','work_hours'];
}