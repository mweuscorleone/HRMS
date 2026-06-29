<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeKpi;

class EmployeeKpiController extends Controller
{
    //attach employee to kpi
    public function store(Request $request){
        $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,employee_id'],
            'kpi_id'      => ['required', 'integer', 'exists:kpis,id'],
            'period'      => ['required', 'date'],
            'target'      => ['required', 'numeric'],
            'actual'      => ['required', 'numeric'],
            'score'       => ['required', 'numeric']
        ]);

        $employeeKpi = EmployeeKpi::updateOrcreate([
                        'employee_id' => $employee_id,
                        'kpi_id'      => $kpi_id
        ],[
                        'period'    => $request->period,
                        'target'    => $request->target,
                        'actual'    => $request->actual,
                        'score'     => $request->score
        ]);

        return response()->json([
            'status'   => 'success',
            'message'   => 'saved successfully!'
        ], 201);
    }
    //remove employee kpi
    public function destroy($id){
        $employeekpi = EmployeeKpi::find($id);
        if(!$employeekpi){
            return response()->json([
                'status'  => 'failed',
                'message'  => 'Employee not found'
            ], 404);
        }

        $employeekpi->delete();

        return response()->json([
            'status'  => 'status',
            'message'  => 'employeee unassigned successfully!'
        ], 200);
    }

    //geting all employees with kpis
    public function index(Request $request){
        $request->validate([
            'employee_name'  => ['nullable', 'string'],
            'kpi_name'    => ['nullable', 'string'],
            'kpi_status' => ['nullable', 'string', 'in:draft,archieved,inactive,depreciated'],
            'period_start'   => ['nullable', 'date'],
            'period_end'    =>  ['nullable', 'date']

        ]);

        $query = EmployeeKpi::with(['employee','kpi']);

        //filter by employee name (first, middle and last)
        if($request->filled('employee_name')){
            $query->whereHas('employee', function ($q) use ($request){
                $q->where('first_name', 'like', '%' . $request->employee_name . '%')
                    ->orWhere('middle_name', 'like', '%' . $request->employee_name . '%')
                    ->orWhere('last_name' , 'like', '%' . $request->employee_name . '%');
            });
        }

        //filter by kpi name
        if($request->filled('kpi_name')){
            $query->whereHas('kpi', function ($q) use ($request){
                $q->where('name', 'like', '%' . $request->kpi_name . '%');
            });
        }

        //filter by kpi_status
        if($request->filled('kpi_status')){
            $query->whereHas('kpi', function ($q) use ($request){
                $q->where('status', $request->status);
            });
        }

        //filter by period
        if($request->filled('period_start') && $request->filled('period_end')){
            $query->whereBetween('period', [$request->period_start, $request->period_end]);
        }


        $employeKpis = $query->get()->map(function ($employeeKpi){
                    $fullName = $employeeKpi->employee->first_name . ' ' . $employeeKpi->employee->last_name;

                    return [
                          'ID'   => $employeKpis->id,
                          'Employee name'  => $fullName,
                          'Kpi title' => $employeKpis->kpi->name,
                          'Kpi description' => $employeeKpi->kpi->description,
                          'Kpi weight'  => $employeeKpi->kpi->weight,
                          'Kpi period' => $employeeKpi->period,
                          'Kpi target' => $employeeKpi->target,
                          'Employee actual' => $employeeKpi->actual,
                          'Employee score' => $employeeKpi->score,
                          'kpi status' => $employeeKpi->kpi->status,
                    ];


        });

        if($employeeKpis->isEmpty()){
            return response()->json([
                'status'  => 'success',
                'message'  => 'No employee kpis data found'
            ], 200);
        }
        return response()->json([
            'status' => 'success',
            'count'  => $employeeKpis->count(),
            'data'    => $employeeKpis
        ], 200);
    }
}
