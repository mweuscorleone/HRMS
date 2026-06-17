<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Position extends Model
{
    use HasFactory,SoftDeletes;

    protected $primaryKey = 'position_id';

    protected  $fillable = [
                'department_id',
                'title',
                'code',
                'level',
                'description',
                'basic_salary',
                'status'
    ];

    public function department(){
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }
    public function employee(){
        return $this->hasMany(Employee::class);
    }
}
