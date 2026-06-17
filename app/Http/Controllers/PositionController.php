<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Position;

class PositionController extends Controller
{
    //create new position

    public function store(Request $request){
        $request->validate([
            'department_id' => 'required|integer|exists:departments,department_id',
            'title'   => 'required|string|unique:positions,title',
            'description' => 'nullable|string',
            'level'   => 'nullable|integer|min:1',
           'basic_salary'  => 'nullable|numeric',
        ],
        [
            'department_id.exists'  => 'department is not exist please try again'
        ]
        );

        $latestPosition = Position::latest('position_id')->value('position_id');
        $nextPosition = $latestPosition ? $latestPosition + 1 : 1;
        $code = 'PS' . str_pad($nextPosition, 2, '0', STR_PAD_LEFT);

        $position = Position::create([
                    'department_id'  => $request->department_id,
                    'title'   => $request->title,
                    'code'   => $code,
                    'description'  => $request->description ?? null,
                    'level'   => $request->level ?? null,
                    'basic_salary' => $request->basic_salary ?? null,
                    'status'  => $request->status ?? true
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Position created successfully!',
            'data'    => $position 
        ], 201);
    }

    //update an existing position

    public function update(Request $request, $id){
        $position = Position::where('position_id', $id)->first();

        if(!$position){
            return response()->json([
                'status' => 'failed',
                'message' =>  'position not found'
            ], 404);
        }

        $request->validate([
            'department_id' => 'sometimes|numeric|exists:departments,department_id',
            'title'   => 'sometimes|string',
            'description'  => 'sometimes|string',
            'level'    => 'sometimes|integer',
            'basic_salary'  => 'sometimes|numeric'
        ]);

        $position->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'position updated successfully!',
            'updated fields'  => array_keys($request->all())
        ], 200);
    }
    //change position status to active or inactive

    public function changeStatus($id){
        $position = Position::where('position_id', $id)->first();

        if(!$position){
            return response()->json([
                'status' => 'failed',
                'message' =>  'position not found'
            ], 404);
        }
        if($position->status){
            Position::where('position_id', $position->position_id)->update([
                'status'  => false
            ]);

            return response()->json([
            'status' => 'success',
            'message' => 'position deactivated successfully!'
            
        ], 200);
        }
        Position::where('position_id', $position->position_id)->update([
                'status'  => true
            ]);

            return response()->json([
                    'status' => 'success',
                    'message' => 'position activated successfully!'
                    
                        ], 200);


    }

    //deleting postion
    public function destroy($id){
        $position = Position::where('position_id', $id)->first();

        if(!$position){
            return response()->json([
                'status' => 'failed',
                'message' =>  'position not found'
            ], 404);
        }

        $position->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'position deleted successfully!'
            
                ], 200);

    }

    //get all position

    public function index(Request $request){

        $request->validate([
            'title'  => ['nullable', 'string'],
            'department' => ['nullable', 'string'],
            'level'   => ['nullable', 'integer'],
            'status'   => ['nullable', 'string', 'in:active,inactive']
        ]);

        $query = Position::with(['department']);

        //filter by title
        if($request->filled('title')){
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        //filter by department
        if($request->filled('department')){;
            $query->whereHas('department', function ($q) use($request){
                $q->where('department_name', 'like', '%' . $request->department . '%');
            });
        }

        //filter by level
        if($request->filled('level')){
            $query->where('title', 'like', '%' . $request->level . '%');
        }

        //filter by position status

        if($request->status === 'active'){
            $query->where('status', true);
        }
        if($request->status === 'inactive'){
            $query->where('status', false);
        }

        $positions = $query->get()->map(function ($position){
                        return [
                            'Position ID'  => $position->position_id,
                            'Title'    => $position->title,
                            'Code'    => $position->code,
                            'Position description'  => $position->description ? : 'NA',
                            'Department' => $position->department->department_name,
                            'Level'  => $position->level,
                            'Basic Salary'  => $position->basic_salary,
                            'Status'  => $position->status ? 'active' : 'inactive'
                        ];
        });

        if($positions->isEmpty()){
            return response()->json([
                'status' => 'failed',
                'message' => 'NO position record found'
            ], 200);
        }

        return response()->json([
            'status'  => 'success',
            'count'   => $positions->count(),
            'data'   => $positions
        ], 200);

    }
}
