<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAuditRequest;
use App\Models\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         try {
            $audit = Audit::where('is_deleted', false)
            ->where('is_active', true)
            ->orderBy('created_at', 'asc')
            ->get();
            if ($audit->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No audit found'
                ])->setStatusCode(404);
            }
            return response()->json([
            'status' => true,
            'data' => $audit
        ])->setStatusCode(200);

        }catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => 'Error retrieving audit: ' . $error->getMessage()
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
                'batch_id' => 'required|int',
                'quantity' => 'required|int',
                'status'=> 'required|int'
            ]);
            $data['created_by'] = Auth::id();

            $audit = new Audit($data);
            $audit->save();

             return response()->json([
                'status' => true,
                'message' => 'Audit created successfully',
                'data' => $audit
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
    public function show(Audit $audit)
    {
         try {
            if ($audit->is_deleted &&  $audit->is_active){
                return response()->json([
                   'status' => true,
                    'message' => 'Audit retrieved successfully',
                    'data' => $audit
                ])->setStatusCode(200);
            }

            return response()->json([
                'status' => false,
                'message' => 'Audit not found',
            ])->setStatusCode(404);

        }catch(\Exception $error){
            return response()->json([
                'status' => false,
                'message' => 'Error retrieving audit: ' . $error->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Audit $audit)
    {
        try {
            $data =  $request->validate([
                'quantity' => 'required|int',
                'status'=> 'required|int',
            ]);
            $audit->update($data);
            return response()->json([
                'status' => true,
                'message' => 'Audit updated successfully',
                'data' => $audit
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
    public function destroy(Audit $audit)
    {
        try {
            if ($audit->trashed()) {
                return response()->json([
                    'status' => false,
                    'message' => 'audit already deleted',
                ])->setStatusCode(404);
            }

            $audit->delete();

            return response()->json([
                'status' => true,
                'message' => 'Audit deleted successfully',
            ])->setStatusCode(200);

        } catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => 'Error deleting Audit: ' . $error->getMessage()
            ])->setStatusCode(500);
        }
    }
}
