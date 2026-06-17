<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;

class UserController extends Controller
{
    //create new user account

    public function store(Request $request){
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:4',
            'role_id'   => 'required|integer|exists:roles,id',
            'expire_date_time' => 'nullable|date|after:now'

        ],
        [
            'email.unique' => 'user with the same email address already exists, please try again',
            'role_id.exists' => 'provided role does not exist please try again',
            'expire_date_time.after' => 'expire date must be today or a future date'

        ]);

        $user = User::create([
                'name'  => $request->name,
                'email'  => $request->email,
                'password' => bcrypt($request->password),
                'role_id'  => $request->role_id,
                'expire_date_time' => $request->expire_date_time ?? '2100-12-31 23:59:59'

        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'user account created successfully!',
            'data'    => $user
        ], 201);
    }

    //updating use details

      public function update(Request $request, $id){
        $currentUser = $request->user()->id;
        $user = User::find($id);
        if(!$user){
            return response()->json(['message' => 'user is not found, please try again'], 404);
        }
        $currentUser = $request->user()->id;
        if($user->id === $currentUser){
            return response()->json([
                'status' => false,
                'message' => 'you can\'modify you own account'
            ], 400);
        }

        
        $fields = $request->validate([
            'name'  => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email',
            'password' => 'sometimes|string|min:4',
            'role_id' => 'sometimes|integer|exists:roles,id',
            'expire_date_time' => 'sometimes|date|after:now'
        ],
        [
            'email.unique' => 'user with the same email address already exists, please try again',
            'role_id'    => 'role is not found please try again',
            'expire_date_time.after' => 'expire date must be today or a future date'

        ]);

        if(isset($fields['password'])){
            $fields['password'] = bcrypt($fields['password']);
        }

        $user->update($fields);


      

        return response()->json([
            'status' => 'success',
            'message' => 'user account updated successfully!',
            'updated fields'    => array_keys($fields)
        ], 200);
    }


    //deleting user

    public function destroy($id){
          
        $user = User::find($id);

        if(!$user){
            return response()->json(['message' => 'user is not found, please try again'], 404);
        }

        $user->delete();


        return response()->json([
            'status' => 'success',
            'message' => 'user account deleted successfully!'
        ], 200);



    }

    //Get users List

    public function index(Request $request)
    {
        $request->validate([
            'role'  => ['nullable',
                        'string',
                    'exists:roles,name'],

            'user_name' => ['nullable',
                            'string', 'exists:users,name'] ,


            
        ],
        [
            'role.exists'  => 'No role found matching to your choice',
            'user_name.exists' => 'No user name found matching to your choice'
        ]);


        $query = User::with(['role']);


        //filer by user's name

        if($request->filled('user_name')){
            $query->where('name', 'like', '%' . $request->user_name . '%');
        }

        //filter by user's role

        if($request->filled('role')){
            $query->whereHas('role', function ($q) use($request){
                $q->where('name', 'like', '%' . $request->role . '%');
            });
        }

        $data = [];

        $users = $query->get()->map(function($user){
                    if($user->expire_date_time){
                        $user->expire = Carbon::parse($user->expire_date_time)->isPast() ? "Expired" : "Active";
                    }
                  return [
                        "UserID"  => $user->id,
                        "Full name" => $user->name,
                        "Role"    => $user->role->name,
                        'Email'    => $user->email,
                        'Acount status' => $user->expire,
                        'Account Expired at' => Carbon::parse($user->expire_date_time)->diffForHumans(),
                        'Created at' =>Carbon::parse($user->created_at)->format('Y-m-d H:i:s')
                  ];
        });


        if($users->isEmpty()){
            return response()->json([
                'status'  => false,
                'message' => 'NO user record found'
            ], 200);
        }

        return response()->json([
            'status'  => true,
            'count'   => $users->count(),
            'data'    => $users
        ], 200);
    }


    
}
