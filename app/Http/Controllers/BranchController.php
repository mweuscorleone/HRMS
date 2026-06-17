<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BranchController extends Controller
{
    //creating new branch

    public function store(Request $request){
        $request->validate([
            'name'  => 'required|string|unique:branches,name',
            'country' => 'nullable|string',
            'city'   => 'nullable|string',
            'address' => 'nullable|string',
            'email'   => 'nullable|string|unique:branches,email',
            'phone'  => 'nullable|string'
        ]);

        $latestBranch = Branch::latest('branch_id')->value('branch_id');
        $nextBranch = $latestBranch ? $latestBranch + 1 : 1;
        $code = 'BRNCH' . str_pad($nextBranch, 2, '0', STR_PAD_LEFT);

        $branch = Branch::create([
                    'name'  => $request->name,
                    'code'  => $code,
                    'country' => $request->country ?? 'Tanzania',
                    'city'  => $request->city ?? null,
                    'address' => $request->address ?? null,
                    'email'  => $request->email ?? null,
                    'phone'  => $request->phone ?? null
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Branch created successfully!',
            'branch'   => $branch
        ], 201);
    }
    //updating existing branch

    public function update(Request $request, $id){
        $branch  = Branch::find($id);
        if(!$branch){
            return response()->json([
                'status'  => 'failed',
                'message' => 'No branch found matching to your choice, please try agai'
            ], 404);
        }
        $request->validate([
            'name'  => 'sometimes|string',
            'country' => 'sometime|string',
            'city'   => 'sometimes|string',
            'address' => 'sometimes|string',
            'email'   => 'sometimes|string|unique:branches,email',
            'phone'  => 'sometimes|string'
        ]);

        DB::table('branches')->where('branch_id', $branch->branch_id)->update([
                    'name' => $request->name ?? $branch->name,
                    'country'  => $request->country ?? $branch->country,
                    'code'    => $request->code ?? $branch->code,
                    'city'   => $request->city ?? $branch->city,
                    'address'  => $request->address ?? $branch->address,
                    'email'  => $request->email ?? $branch->email,
                    'phone'  => $request->phone ?? $branch->phone,
                    'status'  => $request->status ?? $branch->status,
                    'updated_at' => now()
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Branch updated successfully!',
            'updated field' => array_keys($request->all())
        ], 200);


    }

    //deleting branch 

    public function destroy($id){
        $branch  = Branch::find($id);
        if(!$branch){
            return response()->json([
                'status'  => 'failed',
                'message' => 'No branch found matching to your choice, please try agai'
            ], 404);
        }

        $branch->delete();
        return response()->json([
            'status'  => 'success',
            'message' => 'Branch deleted successfully!'
        ], 200);

    }
    //change status of the branch

    public function changeStatus($id){
         $branch  = Branch::find($id);
        if(!$branch){
            return response()->json([
                'status'  => 'failed',
                'message' => 'No branch found matching to your choice, please try agai'
            ], 404);
        }

        if($branch->status){
            DB::table('branches')->where('branch_id', $branch->branch_id)->update([
                'status' => false,
                'updated_at' => now()
            ]);
            return response()->json([
                'status'  => 'success',
                'message' => 'Branch deactivated successfully!'
            ], 200);
        }
        DB::table('branches')->where('branch_id', $branch->branch_id)->update([
                'status' => true,
                'updated_at' => now()
            ]);
            return response()->json([
                'status'  => 'success',
                'message' => 'Branch activated successfully!'
            ], 200);
        

    }

    //get all branches

    public function index(Request $request){
        $request->validate([
            'name' => ['nullable', 'string'],
            'code'  => ['nullable', 'string'],
            'country'  => ['nullable', 'string'],
            'city'  => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive']
        ]);

        $query = Branch::query();

        //filter by branch name

        if($request->filled('name')){
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        //filter by branch code

        if($request->filled('code')){
            $query->where('code', 'like', '%' . $request->code . '%');
        }
        //filter by branch country

        if($request->filled('coutry')){
            $query->where('country', 'like', '%' . $request->country . '%');
        }
        //filter by branch city

        if($request->filled('city')){
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        //filter by branch status

        if($request->status == 'active'){
            $query->where('status', true);
        }
        if($request->status == 'inactive'){
            $query->where('status', false);
        }

        $branches = $query->get()->map(function ($detail){
                    return [
                        'Branch code' => $detail->code,
                        'Branch ID'   => $detail->branch_id,
                        'Branch'    => $detail->name,
                        'Country'    => $detail->country,
                        'City'   => $detail->city,
                        'Address'  => $detail->address,
                        'Email'   => $detail->email,
                        'Contact' => $detail->phone,
                        'Status'   => $detail->status ? 'active' : 'inactive',
                        'Created at'  => Carbon::parse($detail->created_at)->format('Y-m-d H:i:s'),
                        'Deleted at'  => $detail->deleted_at ? Carbon::parse($detail->deleted_at)->format('Y-m-d H:i:s') : null
                    
                    ];
        });

        if($branches->isEmpty()){
            return response()->json([
                'status' => 'failed',
                'message' => 'No branch record found'
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'count'  => $branches->count(),
            'data'  => $branches
        ], 200);
    }

}
