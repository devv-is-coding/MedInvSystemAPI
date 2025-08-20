<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try { 
        $stocks = Stock::where('is_deleted', false)
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();

            if ($stocks->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No stocks found'
                ])->setStatusCode(404);
            }
        return response()->json([
            'status' => true,
            'data' => $stocks
        ])->setStatusCode(200);
        } catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => 'Error retrieving stocks: ' . $error->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'sku' => 'nullable|string|max:255|unique:stocks,sku',
                'name' => 'required|string|max:50',
                'description' => 'nullable|string|max:50',
                'unit' => 'nullable|string|max:50',
            
            ]);
            $data['created_by'] = Auth::id();

            $stock = new Stock($data);
            $stock->save();

            return response()->json([
                'status' => true,
                'message' => 'Stock created successfully',
                'data' => $stock
            ])->setStatusCode(200);


        } catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => 'Error creating stock: ' . $error->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Stock $stock)
    {
        try{
            if (!$stock->is_deleted &&  $stock->is_active) {
                return response()->json([
                    'status' => true,
                    'message' => 'Stock retrieved successfully',
                    'data' => $stock
                ])->setStatusCode(200);
            }

            return response()->json([
                'status' => false,
                'message' => 'Stock not found',
            ])->setStatusCode(404);

        } catch(\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => 'Error retrieving stock: ' . $error->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stock $stock)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:50',
                'description' => 'nullable|string|max:50',
                'unit' => 'nullable|string|max:50'
            ]);

            $stock->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Stock updated successfully',
                'data' => $stock
            ])->setStatusCode(201);

        } catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => 'Error updating stock: ' . $error->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stock $stock)
    {
        try {
            if ($stock->trashed()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Stock already deleted',
                ])->setStatusCode(404);
            }
            $stock->delete();

            return response()->json([
                'status' => true,
                'message' => 'Stock deleted successfully',
            ])->setStatusCode(200);

        } catch (\Exception $error) {
            return response()->json([
                'status' => false,
                'message' => 'Error deleting stock: ' . $error->getMessage()
            ])->setStatusCode(500);
        }
    }
}
