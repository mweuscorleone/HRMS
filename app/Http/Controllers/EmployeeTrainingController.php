<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeTraining;
class EmployeeTrainingController extends Controller
{
    //create new employee training
    public function store(Request $request){
        $request->validate([
            'employee_id'  => ['required', 'integer', 'exists:employees,employee_id'],
            'training_id'  => ['required', 'integer', 'exists:trainings,id'],
            'score'     => ['required', 'integer','min:1']
        ]);

        $employeTraining = EmployeeTraining::create([
                        'employee_id'  => $request->employee_id,
                        'training_id'  => $request->training_id,
                        'score'    => $request->score,
                        'status'   => $request->status ?? 'assigned'
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Employee assigned to Training successfully!',
            'data'    => $employeTraining
        ], 201);
    }

    //updating assigment details
    public function update(Request $request, $id){
        $employeTraining = EmployeeTraining::find($id);

        if(!$employeTraining){
            return response()->json([
                'status'  => 'failed',
                'message'  => 'Employee assignment not found'
            ], 404);
        }
        $request->validate([
            'employee_id'  => ['sometimes', 'integer', 'exists:employees,employee_id'],
            'training_id'  => ['sometimes', 'integer', 'exists:trainings,id'],
            'score'     => ['sometimes', 'integer', 'min:1'],
            'status'    => ['sometimes', 'string', 'in:assigned,in_progress,completed,failed,absent,cancelled,certified']
        ]);


        $employeTraining->update($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Updated successfully!',
            'updated fields'  => array_keys($request->all())
        ], 200);
    }

    //delete assignment
    public function destroy($id){
        $employeTraining = EmployeeTraining::find($id);

        if(!$employeTraining){
            return response()->json([
                'status'  => 'failed',
                'message'  => 'Employee assignment not found'
            ], 404);
        }

        $employeTraining->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'deleted successfully!'
           
        ], 200);


    }

    //geting all assigment
    public function index(Request $request){
        $request->validate([
            'employee_name' => ['nullable', 'string'],
            'training_title'  => ['nullable', 'string'],
            'start_date'   => ['nullable', 'date'],
            'closing_date' => ['nullable', 'date'],
            'status'   => ['nullable', 'string', 'in:assigned,in_progress,completed,failed,absent,cancelled,certified']
        ]);

        $query = EmployeeTraining::with(['employee', 'training']);

        //filter by employee name
        if($request->filled('employee_name')){
            $query->whereHas('employee', function  ($q) use($request){
                $q->where('first_name', 'like', '%' . $request->employee_name . '%')
                    ->orWhere('middle_name', 'like', '%' . $request->employee_name . '%')
                    ->orWhere('last_name', 'like', '%' . $request->last_name . '%');
            });
        }
        if($request->filled('training_title')){
            $query->whereHas('training', function ($q) use ($request){
                $q->where('title', 'like', '%' . $request->training_title . '%');
            });
        }
        //filter by start date and closing date
        if($request->filled('start_date') && $request->filled('closing_date')){
            $query->whereHas('training', function ($q) use ($request){
                $q->whereBetween('start_date', [$request->stard_date, $request->closing_date]);
            });
        }
        //filter by training status
        if($request->filled('status')){
            $query->where('status', $request->status);
        }

        $employeTrainings = $query->get()->map(function ($employeTraining){
                    $fullName = $employeTraining->employee->first_name . " " . $employeTraining->employee->last_name;

                    return [
                        'ID'  => $employeTraining->id,
                        'Employee name'  => $fullName,
                        'Training title'  => $employeTraining->training->title,
                        'Start date'   => $employeTraining->training->start_date,
                        'End date'   => $employeTraining->training->end_date,
                        'score'    => $employeTraining->score,
                        'Status'   => $employeTraining->status
                    ];
        });
        
        if($employeTrainings->isEmpty()){
            return response()->json([
                'status'  => 'success',
                'message' => 'No employee attending any training '
            ], 200);
        }

        return response()->json([
            'status'  => 'success',
            'count'   => $employeTrainings->count(),
            'data'    => $employeTrainings
        ], 200);
    }
    
}
