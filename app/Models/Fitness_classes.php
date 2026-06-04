<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fitness_classes extends Model
{
    use HasFactory;
    protected $table = 'fitness_classes';
    protected $fillable = [
        'Branch_id',
        'Trainer_id',
        'Class_name',
        'Schedule',
        'max_capacity'
    ];

    public function Trainers()
    {
        return $this->belongsTo(Trainers::class, 'Trainer_id');
    }

}
