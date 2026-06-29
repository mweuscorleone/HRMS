<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PayrollPeriod;

class PayrollPeriodController extends Controller
{
    //create new payroll period
    public function store(Request $request){
        $request->validate([
            'month'  => 'required|integer|min:1',
            'year'   => 'required|integer|max:4',
            'start_date' => 'required|date',
            'end_date'   => 'required|date'
            
        ]);

        $payrollPeriod = PayrollPeriod::create([
                        'month'   => $request->month,
                        'year'    => $request->year,
                        'start_date'  => $request->start_date,
                        'end_date'   => $request->end_date,
                        'status'     => $request->status ?? 'draft'
        ]);


        return response()->json([
            'status'  => 'success',
            'message' => 'Payroll period created successfully!',
            'data'    => $payrollPeriod
        ], 201);
    }

    //update existing payroll period
    public function update(Request $request, $id){
        $payrollPeriod = PayrollPeriod::find($id);

        if(!$payrollPeriod){
            return response()->json([
                'status' => 'failed',
                'message' => 'No payroll period found, please try again'
            ], 404);
        }
        $request->validate([
            'month'  => 'sometimes|integer|min:1',
            'year'   => 'sometimes|interger|max:4',
            'start_date'  => 'sometimes|date',
            'end_date'   => 'sometimes|date',
            'status'   => 'sometimes|string|in:open,processing,approved,paid,closed'
        ]);

        $payrollPeriod->update($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'payroll period updated successfully!',
            'updated fields'  => array_keys($request->all())
        ], 200);
    }
    //delete payroll period
    public function destroy($id){
         $payrollPeriod = PayrollPeriod::find($id);

        if(!$payrollPeriod){
            return response()->json([
                'status' => 'failed',
                'message' => 'No payroll period found, please try again'
            ], 404);
        }

        $payrollPeriod->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'payroll period deleted successfully!'
        ], 200);

    }

    //all payroll periods
    public function index(Request $request){
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date'
        ]);

        $query = PayrollPeriod::query();

        //filter by start and end dates
        if($request->filled('start_date') && $request->filled('end_date')){
            $query->whereBetween('start_date', [$request->start_date, $request->end_date]);
    }

    $payrollPeriods = $query->get()->map(function ($period){
                    return [
                        'Id'  => $period->id,
                        'Month'  => $period->month,
                        'Year'   => $period->year,
                        'Start date' => $period->start_date,
                        'End date'    => $period->end_date,
                        'Status'      => $period->status
                    ];
    });

    if($payrollPeriods->isEmpty()){
        return response()->json([
            'status'  => 'success',
            'message'  => 'No Payroll period record found'
        ], 200);
    }

    return response()->json([
        'status'  => 'success',
        'count'  => $payrollPeriods->count(),
        'data'   => $payrollPeriods
    ], 200);
}
}
