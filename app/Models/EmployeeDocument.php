<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'document_type',
        'file_name', 'file_path', 'expire_date', 'status'
    ];


    public function employee(){
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
