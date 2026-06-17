<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeBankAccount extends Model
{
     protected $fillable = [
        'employee_id', 'bank_name', 'account_name', 
        'account_number', 'currency'
     ];

     public function employee(){
        return $this->belongsTo(Employee::class, 'employee_id');

     }
}
