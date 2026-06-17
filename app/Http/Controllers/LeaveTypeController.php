<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeaveType;
use Illuminate\Support\Facades\DB;

class LeaveTypeController extends Controller
{
    //create new leave type
    public function store(Request $request){
        $request->validate([
            'name'  => 'required|string|unique:leave_types,name',
            'days_allowed' => 'required|integer|min:1',
            'carry_forward'  => 'sometimes|boolean',
            'status'  => 'sometimes|boolean'
        ], 
        [
            'days_allowed.min' => 'days allowed must be greater than 0',
            'name.unique'  => 'leave type already exists with the same name, please try again'
        ]);

        $leaveType = LeaveType::create([
                    'name'  => $request->name,
                    'days_allowed' => $request->days_allowed,
                    'carry_forward' => $request->carry_forward ?? true,
                    'status'   => $request->status ?? true
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'leave type created successfully!',
            'data'    => $leaveType
        ], 201);
    }

    //updating existing leave type
    public function update(Request $request, $id){
        $leaveType = LeaveType::find($id);

        if(!$leaveType){
            return response()->json([
                'message'  => 'leave type not found please try again!'
            ], 404);

        }
        $fields = $request->validate([
            'name'   => 'sometimes|string',
            'days_allowed' => 'sometimes|integer|min:1',
            'carry_forward'  => 'sometimes|boolean',
            'status'   => 'sometimes|boolean'
        ]);

        $leaveType->update($fields);

        return response()->json([
            'status' => 'success',
            'message' => 'leave type updated successfully!',
            'updated fields' => array_keys($fields)
        ], 200);
    }

    //deleting leave type
    public function destroy($id){
        $leaveType = LeaveType::find($id);

        if(!$leaveType){
            return response()->json([
                'message'  => 'leave type not found please try again!'
            ], 404);

        }

        $leaveType->delete();

        
        return response()->json([
            'status' => 'success',
            'message' => 'leave type deleted successfully!'
        ], 200);


    }
    //activate or deactivated leave types

    public function changeStatus($id){
        $leaveType = LeaveType::find($id);

        if(!$leaveType){
            return response()->json([
                'message'  => 'leave type not found please try again!'
            ], 404);
        }

       $record =  DB::table('leave_types')->where('id', $leaveType->id)->first();

       if($record->status){
          DB::table('leave_types')->where('id', $record->id)->update([
            'status' => false
          ]);
          return response()->json([
            'status' => 'success',
            'message' => 'leave type deactivated successfully!'
          ], 200);
       }

       DB::table('leave_types')->where('id', $record->id)->update([
        'status' => true
       ]);

       return response()->json([
        'status' => 'success', 
        'message' => 'leave type activated successfully!'
       ], 200);

    }

    //geting all leave types

    public function index(){
        $leaveTypes = LeaveType::all();

        if($leaveTypes->isEmpty()){
            return response()->json([
                'status'  => false,
                'message' => 'No leave types data found'
            ], 200);
        }

        return response()->json([
            'status' => true,
            'count'  => $leaveTypes->count(),
            'data'   => $leaveTypes
        ], 200);

    }
}

