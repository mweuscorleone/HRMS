<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;
use Carbon\Carbon;
class TrainingController extends Controller
{
    //create new training
    public function store(Request $request){
        $request->validate([
            'title'  => 'required|string|unique:trainings,title',
            'description' => 'required|string',
            'start_date'   => 'required|date|after_or_equal:today',
            'end_date'  => 'required|date|after:today'
        ],
        [
            'title.unique'  => 'training title already exist please try again'
        ]
        );

        $training = Training::create([
                    'title'  => $request->title,
                    'description' => $request->description,
                    'start_date'  => $request->start_date,
                    'end_date'    => $request->end_date
        ]);


        return response()->json([
            'status' => 'success',
            'message' => 'Training created successfully!',
            'data'   => $training
        ], 201);
    }

    //update training
    public function update(Request $request, $id){
        $training = Training::find($id);
        if(!$training){
            return response()->json([
                'status' => 'failed',
                'message' => 'No training found matching to you choice'
            ], 404);
        }
        $request->validate([
            'title'  => ['sometimes', 'string'],
            'description' => ['sometimes', 'string'],
            'start_date'   => ['sometimes', 'date', 'after_or_equal:today'],
            'end_date'    => ['sometimes', 'date', 'after:today']
        ]);

        $training->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Training details updated successsfully!',
            'updated fields'   => array_keys($request->all())
        ], 200);

    }

    //delete training
    public function destroy($id){
        $training = Training::find($id);
        if(!$training){
            return response()->json([
                'status' => 'failed',
                'message' => 'No training found matching to you choice'
            ], 404);
        }

        $training->delete();

        return response()->json([
            'status'  => 'success',
            'message'  => 'Training deleted successfully'
        ], 200);

    }

    //get all training
    public function index(Request $request){
        $request->validate([
            'title'  => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date'  => ['nullable', 'date', 'after_or_equal:start_date']
        ]);


        $query = Training::query();

        //filter by Training  title

        if($request->filled('title')){
            $query->where('title', 'like', '%' . $request->title . '%');
        }
        
        //filter by start date and end date
        if($request->filled('start_date') && $request->filled('end_date')){
            $query->whereBetween('start_date', [$request->start_date, $request->end_date]);
        }

        $trainings = $query->get()->map(function ($training){
                        return [
                            'Training ID' => $training->id,
                            'Training title'  => $training->title,
                            'Training description'  => $training->description,
                            'Start date'   => $training->start_date,
                            'End date'   => $training->end_date,
                            'Created at'  => Carbon::parse($training->created_at)->format('Y-m-d H:i:s'),
                            'Updated at'   => Carbon::parse($training->updated_at)->format('Y-m-d H:i:s')
                        ];
        });

        if($trainings->isEmpty()){
            return response()->json([
                'status' => 'succcess',
                'message' => 'No Training data found'
            ], 200);
        }

        return response()->json([
            'status'  => 'success',
            'count'   => $trainings->count(),
            'data'    => $trainings
        ], 200);

    }
}
