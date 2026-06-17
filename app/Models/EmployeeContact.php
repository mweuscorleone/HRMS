<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeContact extends Model
{
    protected $fillable = [
        'employee_id', 'contact_name', 'relationship',
        'phone', 'address'
    ];

    public function employee(){
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
