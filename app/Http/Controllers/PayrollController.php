<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payroll;

class PayrollController extends Controller
{
    //create payroll to an employee 
    public function store(Request $request){
        $request->validate([
            'employee_id'
        ]);
    }
}
