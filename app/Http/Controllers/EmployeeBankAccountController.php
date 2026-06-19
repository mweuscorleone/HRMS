<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeBankAccount;

class EmployeeBankAccountController extends Controller
{
    //create new employee new account
    public function store(Request $request){
        $request->validate([
            'employee_id'  => 'required|integer|exists:employees,employee_id|unique:employee_bank_accounts,employee_id',
            'bank_name'   => 'required|string',
            'account_name' => 'required|string|unique:employee_bank_accounts,account_name',
            'account_number'     => 'required|string|unique:employee_bank_accounts,account_number',
            'currency'   => 'nullable|string|in:TZS,USD,KES,CAD'

        ],
        [
            'employee_id.exists' => 'Employee do not exists please try again!',
            'employee_id.unique' => 'Employee already have an bank account',
            'account_name.unique'  => 'Account name already exists',
            'account_number.unique'  => 'Account number already exists'
        ]);

        $bankAccount = EmployeeBankAccount::create([
                        'employee_id'  => $request->employee_id,
                        'bank_name'    => $request->bank_name,
                        'account_name'  => $request->account_name,
                        'account_number' => $request->account_number,
                        'currency'     => $request->currency ?? 'TZS'
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Bank account created successfully!',
            'data'   => $bankAccount
        ], 201);
    }

    //updating an existing employee bank account
    public function updated(Request $request, $id){
        $bankAccount = EmployeeBankAccount::find($id);

        if(!$bankAccount){
            return response()->json([
                'status'  => 'failed',
                'message'  => 'bank account not found'
            ], 404);

        }
        $request->validate([
            'employee_id'  => 'sometimes|integer|exists:employees,employee_id',
            'bank_name' => 'sometimes|string',
            'account_name'  => 'sometimes|string',
            'account_number'  => 'sometimes|string',
            'currency'    => 'sometimes|string|in:TZS,KES,CAD,USDD'
        ]);

        $bankAccount->update($request->all());

        return response()->json([
            'status'  => 'success',
            'message'  => 'updated successfully!',
            'updated_fields'  => array_keys($request->all())
        ], 200);
    }

    //deleting bank account

    public function destroy($id){
         $bankAccount = EmployeeBankAccount::find($id);

        if(!$bankAccount){
            return response()->json([
                'status'  => 'failed',
                'message'  => 'bank account not found'
            ], 404);
          }
        $bankAccount->delete();

        return response()->json([
            'status'  => 'success',
            'message'  => 'deleted successfully!'
            
        ], 200);
    }

    //get all employee bank accounts

    public function index(Request $request){
        $request->validate([
            'employee_name' => ['nullable', 'string'],
            'bank_name'     => ['nullable', 'string'],
            'account_name'   => ['nullable', 'string'],
            'account_number' => ['nullable', 'string']
        ]);

        $query = EmployeeBankAccount::with(['employee']);

        //filter by employee name

        if($request->filled('employee_name')){
            $query->whereHas('employee', function ($q) use($request){
                $q->where('first_name', 'like', '%' . $request->employee_name . '%');
            });
        }

        //filter by bank name

        if($request->filled('bank_name')){
            $query->where('bank_name', 'like', '%' . $request->bank_name . '%');
        }

         //filter by account name

        if($request->filled('account_name')){
            $query->where('account_name', 'like', '%' . $request->account_name . '%');
        }

         //filter by account_number

        if($request->filled('account_number')){
            $query->where('account_number', 'like', '%' . $request->account_number . '%');
        }

        $bankAccounts = $query->get()->map(function ($bank){
                $employeeName = $bank->employee->first_name .' ' . $bank->employee->last_name;

                return [
                    'Employee'  => $employeeName,
                    'Bank ID' => $bank->id,
                    'Bank name'  => $bank->bank_name,
                    'Account name' => $bank->account_name,
                    'Account number' => $bank->account_number,
                    'Currency'   => $bank->currency
                ];
        });
        if($bankAccounts->isEmpty()){
            return response()->json([
                'status'  => 'success',
                'message'  => 'No Employee Bank Account Records'
            ], 200);
        }

        return response()->json([
            'status'  => 'success',
            'count'   => $bankAccounts->count(),
            'data'   => $bankAccounts
        ], 200);
    }

}
