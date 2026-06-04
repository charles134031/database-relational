<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Trainers extends Model
{
    use HasFactory;
    protected $table = 'Trainers';
    protected $fillable = [
        'Branch_id',
        'Name',
        'Specialization',
        'Hire_date',
    ];


    public function branch()
    {
        return $this->belongsTo(Branches::class, 'Branch_id');
    }
}
