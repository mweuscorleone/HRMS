<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeContact;

class EmployeeContactController extends Controller
{    //creating new employee contact                                                                             
    public function store(Request $request){
        $request->validate([
            'employee_id'  => 'required|integer|exists:employees,employee_id',
            'contact_name'   => 'required|string|unique:employee_contacts,contact_name',
            'relationship'   => 'required|string|in:brother,father,mother,wife,husband,sister,uncle,aunt,
                                    neighbour,other',
            'phone'   => ['required',
                            'string',
                            'regex:/^(06|07)[0-9]{8}$/',
                            'unique:employee_contacts,phone'],

            'address' => 'nullable|string'
        ],
        [
            'employee_id.exists'  => 'Employee is not exists please  try again',
            'contact_name.unique'  => 'contact name already exist please try again',
            'relationship.in'   => 'relationship must be brother, father, mother, wife, husband, sister, uncle, aunt, neighbour or other',
            'phone.regex'   => 'phone number must start with 07 or 06 and lenght of 10 digits'
        ]);

        $employeeContact = EmployeeContact::create([
                            'employee_id'   => $request->employee_id,
                            'contact_name'  => $request->contact_name,
                            'relationship'   => $request->relationship,
                            'phone'    => $request->phone,
                            'address'   => $request->address ?? null
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Employee contact created successfully!',
            'data'   => $employeeContact
        ], 201);
    }

    //update an existing employee contact
    public function update(Request $request, $id){
        $employeeContact = EmployeeContact::find($id);

        if(!$employeeContact){
            return response()->json([
                'status'  => 'failed',
                'message'  => 'employee contact is not found please try again later'
            ], 404);
        }
        $request->validate([
            'employee_id' => 'sometimes|integer|exists:employees,employee_id',
            'contact_name'   => 'sometimes|string',
            'relationship'   => 'sometimes|string|in:brother,father,mother,wife,husband,sister,uncle,aunt,neighbour,other',
            'phone'   => ['sometimes',
                            'string',
                            'regex:/^(06|07)[0-9]{8}$/'],

            'address' => 'nullable|string'
        ]);

        $employeeContact->update($request->all());

        return response()->json([
            'status'  => 'success',
            'message'  => 'Employee contact updated successfully!',
            'updated fields' => array_keys($request->all())
        ], 200);

    }

    //deleting employee contact
    public function destroy($id){
        $employeeContact = EmployeeContact::find($id);

        if(!$employeeContact){
            return response()->json([
                'status'  => 'failed',
                'message'  => 'employee contact is not found please try again later'
            ], 404);
        }
        $employeeContact->delete();

        return response()->json([
            'status'  => 'success',
            'message'  => 'Employee contact deleted successfully!'
        ], 200);


    }

    //getting all employee contacts

    public function index(Request $request){
        $request->validate([
            'employee_name'  => ['nullable', 'string'],
            'contact_name'   => ['nullable', 'string'],
            'relationship'   => ['nullable', 'string'],
            'phone'    => ['nullable', 'string']
        ]);

        $query = EmployeeContact::with(['employee']);

        //filter by employee name

        if($request->filled('employee_name')){
            $query->whereHas('employee', function ($q) use($request){
                $q->where(function ($subQuery) use ($request){
                    $subQuery->where('first_name', 'like', '%' . $request->employee_name . '%')
                            ->orWhere('middle_name', 'like', '%' . $request->employee_name . '%')
                            ->orWhere('last_name', 'like', '%' . $request->employee_name . '$');
                });
            
            });
        }

        //filter by contact name
        if($request->filled('contact_name')){
            $query->where('contact_name',  'like' . '%' .$request->contact_name . '%');
        }

        //filter by relationship
        if($request->filled('relationship')){
            $query->where('relationship', 'like', '%' . $request->relationship . '%');
        }
        
        //filter by phone
        if($request->filled('phone')){
            $query->where('phone', 'like', '%' . $request->phone . '%');
        }

        $employeeContacts  = $query->get()->map(function ($data){
                            $employee = $data->employee->first_name  .  " "
                                        . $data->employee->last_name;
                            return [
                                'Contact ID'  => $data->id,
                                'Employee'   => $employee,
                                'Contact Person'  => $data->contact_name,
                                'Relationship'  => $data->relationship,
                                'Phone'  => $data->phone,
                                'Address'  => $data->address
                            ];
        });

        if($employeeContacts->isEmpty()){
            return response()->json([
                'status'  => 'success',
                'message' => 'No Employee contacts records Found'
            ], 200);
        }

        return response()->json([
            'status'  => 'success',
            'count'  => $employeeContacts->count(),
            'data'  => $employeeContacts
        ], 200);
    }
}
