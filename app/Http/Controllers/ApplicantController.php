<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Applicant;

class ApplicantController extends Controller
{
    //create new applicant
    public function store(Request $request){
        $request->validate([
            'job_position_id' => 'required|integer|exists:job_positions,id',
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'     => 'required|email|unique:applicants,email',
            'phone'     => ['required', 'string',
                            'regex:/^(06|07)[0-9]{8}$/',
                           'unique:applicants,phone'],
            'resume'   => 'required|string|max:255'
        ],
        [
            'job_position_id.exists'  => 'job position is not exist',
            'email.unique'  => 'applicant email is already exists',
            'phone.unique'  => 'applicant phone already exists',
            'phone.regex'   => 'phone must be start with 07 0r 06 length is 10'
        ]);

        $applicant = Applicant::create([
                    'job_position_id' => $request->job_position_id,
                    'first_name'  => $request->first_name,
                    'last_name'  => $request->last_name,
                    'email'    => $request->email,
                    'phone'    => $request->phone,
                    'resume'   => $request->resume
        ]);

        return response()->json([
            'status'  => 'success',
            'message'  => 'Applicant created & job applied successfully'
        ], 201);

    }

    //update an existing applicant
    public function update(Request $request, $id){
        $applicant  = Applicant::find($id);

        if(!$applicant){
            return response()->json([
                'status'  => 'failed',
                'message'  => 'applicant not found'
            ], 404);
        }
        $request->validate([
            'job_position_id'  => ['sometimes', 'integer', 'exists:job_positions,id'],
            'first_name'   => ['sometimes', 'string', 'max:255'],
            'last_name'    => ['sometimes', 'string', 'max:255'],
            'email'       => ['sometimes', 'email'],
            'phone'    => ['sometimes', 'string'],
            'resume'   => ['sometimes', 'string'],
            'status'   => ['sometimes', 'string', 'in:applied,under_review,shortlisted,interview_scheduled,passed,offered,accepted,hired,rejected,withdrawn']
 
        ]);

        $applicant->update($request->all());

        return response()->json([
            'status'  => 'success',
            'message'  => 'application updated successfully!',
            'updated field'  => array_keys($request->all())
        ], 200);

    }
    //delete applicant
    public function destroy($id){
        $applicant  = Applicant::find($id);

        if(!$applicant){
            return response()->json([
                'status'  => 'failed',
                'message'  => 'applicant not found'
            ], 404);
        }

        $applicant->delete();

        return response()->json([
            'status'  => 'success',
            'message'  => 'application deleted successfully!'
        ], 200);

    }

    //get all applicants
    public function index(Request $request){
        $request->validate([
            'job_position' => ['nullable', 'string'],
            'applicant_name' => ['nullable', 'string'],
            'aaplicant_email' => ['nullable', 'string'],
            'applicant_phone'  => ['nullable', 'string'],
            'aaplication_status' => ['nullable', 'string']
        ]);

        $query = Applicant::with(['jobPosition']);

        //filter by applicant's name (first and last name)
        if($request->filled('applicant_name')){
            $query->where('first_name', 'like', '%' . $request->applicant_name . '%')
                    ->orWhere('last_name', 'like', '%' . $request->applicant_name . '%');
        }

        //filter by job position applied
        if($request->filled('job_position')){
            $query->whereHas('jobPosition', function ($q) use($request){
                $q->where('title', 'like', '%' . $request->job_position . '%');
            });
        }
        //filter by applicant's email
        if($request->filled('applicant_email')){
            $query->where('email', 'like', '%' . $request->applicant_email . '%');
        }
        //filter by applicant's phone
        if($request->filled('applicant_phone')){
            $query->where('phone', 'like', '%' . $request->applicant_phone . '%');
        }

        //filter by application status
        if($request->filled('application_status')){
            $query->where('status', 'like', '%' . $request->application_status . '%');
        }

        $applications = $query->get()->map(function($applicant){
                        $fullName = $applicant->first_name . " " . $applicant->last_name;
                        return [
                            'Application ID' => $applicant->id,
                            'Position'      => $applicant->jobPosition->title,
                            'Applicant\'s name' => $fullName,
                            'Applicant\'s email'  => $applicant->email,
                            'Applicant\'s phone'  => $applicant->phone,
                            'Applicant\'s resume'  => $applicant->resume,
                            'Application status'   => $applicant->status
                        ];
        });

        if($applications->isEmpty()){
            return response()->json([
                'status' => 'success',
                'message' => 'No application record found'
            ], 200);
        }

        return response()->json([
            'status'  => 'success',
            'count'   => $applications->count(),
            'data'   => $applications
        ], 200);

    }
    
}
