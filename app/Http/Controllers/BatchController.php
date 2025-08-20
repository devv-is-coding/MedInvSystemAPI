<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Batch;
use Illuminate\Support\Facades\Auth;

class BatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $batches = Batch::where('is_deleted', false)
            ->where('is_active', true)
            ->orderBy('created_at', 'asc')
            ->get();
            if ($batches->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No batches found'
                ])->setStatusCode(404);
            }
            return response()->json([
            'status' => true,
            'data' => $batches
        ])->setStatusCode(200);

        }catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => 'Error retrieving batches: ' . $error->getMessage()
            ])->setStatusCode(500);
        }
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data= $request->validate([
                'stocks_id' =>'required|integer',
                'batch_code' => 'nullable|string|max:50',
                'quantity' => 'required|int',
                'status'=> 'required|int',
                'exp_date' => 'required|date',
            ]);
            $data['created_by'] = Auth::id();

            $batch = new Batch($data);
            $batch->save();

             return response()->json([
                'status' => true,
                'message' => 'Batch created successfully',
                'data' => $batch
            ])->setStatusCode(200);


        }catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => 'Error creating stock: ' . $error->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Batch $batch)
    {
        try {
            if ($batch->is_deleted &&  $batch->is_active){
                return response()->json([
                   'status' => true,
                    'message' => 'Batch retrieved successfully',
                    'data' => $batch
                ])->setStatusCode(200);
            }

            return response()->json([
                'status' => false,
                'message' => 'Batch not found',
            ])->setStatusCode(404);

        }catch(\Exception $error){
            return response()->json([
                'status' => false,
                'message' => 'Error retrieving batch: ' . $error->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Batch $batch)
    {
        try {
            $data =  $request->validate([
                'stocks_id' =>'required|integer',
                'batch_code' => 'nullable|string|max:50',
                'quantity' => 'required|int',
                'status'=> 'required|int',
                'exp_date' => 'required|date',
            ]);
            $batch->update($data);
            return response()->json([
                'status' => true,
                'message' => 'Batch updated successfully',
                'data' => $batch
                ])->setStatusCode(200);
        } catch(\Exception $error){
            return response()->json([
                'status' => false,
                'message' => 'Error updating stock: ' . $error->getMessage()
                ])->setStatusCode(500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Batch $batch)
    {
        try {
            if ($batch->trashed()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Batch already deleted',
                ])->setStatusCode(404);
            }

            $batch->delete();

            return response()->json([
                'status' => true,
                'message' => 'Batch deleted successfully',
            ])->setStatusCode(200);

        } catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => 'Error deleting batch: ' . $error->getMessage()
            ])->setStatusCode(500);
        }
    }
}
