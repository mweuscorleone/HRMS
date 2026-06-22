<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobPosition;
use Carbon\Carbon;

class JobPositionController extends Controller
{
    //create new job position
    public function store(Request $request){
        $request->validate([
            'department_id'  => ['required','integer', 'exists:departments,department_id'],
            'title'   => ['required', 'string', 'max:255'],
            'vacancies'  => ['required', 'integer', 'min:1'],
            'closing_date'  => ['required', 'date', 'after:today'],
          
        ],
        [
            'department_id.exists' => 'department not exists please try again',
            
        ]);

        $jobPosition = JobPosition::create([
                        'department_id' => $request->department_id,
                        'title'   => $request->title,
                        'vacancies' => $request->vacancies,
                        'closing_date' => $request->closing_date,
                        'status'   => $request->status ?? 'open'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'job position created successfully!',
            'data'    => $jobPosition
        ], 201);
    }

    //update an existing job position
    public function update(Request $request, $id){
        $jobPosition = JobPosition::find($id);

        if(!$jobPosition){
            return response()->json([
                'status'  => 'failed',
                'message' => 'job position is not found'
            ], 404);
        }
        $request->validate([
            'department_id' => ['sometimes', 'integer', 'exists:departments,department_id'],
            'title'   => ['sometimes', 'string'],
            'vacancies'  => ['sometimes', 'integer', 'min:1'],
            'closing_date' => ['sometimes', 'date', 'after:today'],
            'status'  => ['sometimes', 'string', 'in:draft,open,closed,cancelled,interviewing,on_hold,filled']
        ]);

        $jobPosition->update($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'job position updated successfully!',
            'updated fields'  => array_keys($request->all())
        ], 200);
    }
    //delete job position
    public function destroy($id){
        $jobPosition = JobPosition::find($id);

        if(!$jobPosition){
            return response()->json([
                'status'  => 'failed',
                'message' => 'job position is not found'
            ], 404);
        }

        $jobPosition->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'job position deleted successfully!'
        ], 200);

    }
    //get all job positions
    public function index(Request $request){
        $request->validate([
            'department_name' => ['nullable','string'],
            'job_title'   => ['nullabe', 'string'],
            'vacancies'  => ['nullable', 'integer'],
            'closing_date' => ['nullable','date']
        ]);

        $query = JobPosition::with(['department']);

        //filter by department name
        if($request->filled('department_name')){
            $query->whereHas('department', function ($q) use($request){
                $q->where('department_name', 'like', '%' . $request->department_name . '%');
            });
        }
        //filter by job_title
        if($request->filled('job_title')){
            $query->where('title', 'like', '%' . $request->job_title . '%');
        }
        //filter by vacancies
        if($request->filled('vacancies')){
            $query->where('vacancies', $request->vacancies);
        }
        //filer by closing date
        if($request->filled('closing_date')){
            $query->whereDate('closing_date', $request->closing_date);
        }

        $jobPositions = $query->get()->map(function ($job){
                            if(Carbon::parse($job->closing_date)->isPast()){
                                $job->status = 'closed';
                                
                            }
                        return [
                            'Job position id'  => $job->id,
                            'Department name'  => $job->department->department_name,
                            'job_title'    => $job->title,
                            'Vacancies'    => $job->vacancies,
                            'Closing date'   => $job->closing_date,
                            'Status'       => $job->status
                        ];
        });
        if($jobPositions->isEmpty()){
            return response()->json([
                'status'  => 'success',
                'message'  => 'No job position record available'
            ], 200);
        }

        return response()->json([
            'status'  => 'success',
            'count'  => $jobPositions->count(),
            'data'   => $jobPositions
        ], 200);
    }
}
