<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTraining extends Model
{
    protected $fillable = [
        'employee_id', 'training_id', 'score', 'status'
    ];

    public function employee(){
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_id');
    }
    public function training(){
        return $this->belongsTo(Training::class);
    }
}
