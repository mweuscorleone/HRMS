<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kpi;
use Carbon\Carbon;

class KpiController extends Controller
{
    //create new kpi
    public function store(Request $request){
        $request->validate([
            'name'  => ['required', 'string', 'unique:kpis,name'],
            'description' => ['required', 'string'],
            'weight'  => ['required', 'integer'],
            'status'  => ['nullable', 'string', 'in:active,inactive,archieved,depreciated,draft']
        ]);


        $kpis = Kpi::create([
                'name' => $request->name,
                'description' => $request->description,
                'weight' => $request->weight,
                'status'  => $request->status ?? 'draft'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kpi created successfully!',
            'data'  => $kpis
        ], 201);
    }

    //updating an existing kpi
    public function update(Request $request, $id){
        $kpis = Kpi::find($id);

        if(!$kpis){
            return response()->json([
                'status' => 'failed',
                'message'  => 'Kpi is not found please try again'
            ], 404);
        }
        $request->validate([
            'name'  => ['sometimes', 'string'],
            'description' => ['sometimes', 'string'],
            'weight'  => ['sometimes', 'integer'],
            'status'  => ['sometimes', 'string', 'in:active,inactive,depreciated,draft,archieved']
        ]);

        $kpis->update($request->all());

        return response()->json([
            'status' => 'success',
            'message'  => 'Kpi updated successfully!',
            'updated fields' => array_keys($request->all())
        ], 200);
    }
    //delete kpi
    public function destroy($id){
         $kpis = Kpi::find($id);

        if(!$kpis){
            return response()->json([
                'status' => 'failed',
                'message'  => 'Kpi is not found please try again'
            ], 404);
        }


        $kpis->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'kpi deleted successfully!'
        ], 200);

    }

    //get all kpis available 

    public function index(Request $request){
        $request->validate([
            'name'  => ['nullable', 'string'],
            'weight' => ['nullable', 'integer'],
            'status' => ['nullable', 'string', 'in:active,inactive,draft,archieved,depreciated']
        ]);

        $query = Kpi::query();

        //filter by kpi name
        if($request->filled('name')){
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        //filter by kpi weight
        if($request->filled('weight')){
            $query->where('weight', $request->weight);
        }

        //filter by kpi status
        if($request->filled('status')){
            $query->where('status', $request->status);
        }


        $kpis = $query->get()->map(function ($kpi) {
                    return [
                        'ID'  => $kpi->id,
                        'Kpi'  => $kpi->name,
                        'description' => $kpi->description,
                        'weight' => $kpi->weight,
                        'status'  => $kpi->status,
                        'created at' => Carbon::parse($kpi->created_at)->format('Y-m-d H:i:s'),
                        'updated at' => Carbon::parse($kpi->updated_at)->format('Y-m-d H:i:s')
                    ];
        });

        if($kpis->isEmpty()){
            return response()->json([
                'status' => 'status',
                'message' => 'No kpis data found'
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'count'  => $kpis->count(),
            'data'  => $kpis
        ], 200);
    }
}
