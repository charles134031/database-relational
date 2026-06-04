<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Branches extends Model
{
    use HasFactory;
    protected $table = 'Branches';
    protected $fillable = [
        'City',
        'Address',
        'phone_number',
    ];
}
