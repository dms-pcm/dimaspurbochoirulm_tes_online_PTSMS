<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Product, Purchase, PurchaseItem};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function store(Request $request) : JsonResponse {
        $request->validate([
            'date' => 'required|date',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();

        try {
            $totalPrice = 0;

            $productIds = collect($request->items)->pluck('product_id');
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($request->items as $item) {
                $product = $products[$item['product_id']];
                $totalPrice += $item['qty'] * $product->price;
            }

            $purchase = Purchase::create([
                'date' => $request->date,
                'total_price' => $totalPrice,
            ]);

            foreach ($request->items as $item) {
                $product = $products[$item['product_id']];

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $product->price
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'data' => $purchase->load('items'),
                'message' => 'Purchase created succesfully'
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'data' => $th->getMessage(),
                'message' => 'Something wrong',
            ], 500);
        }
    }

    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'date' => 'required|date',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();

        try {
            $purchase = Purchase::findOrFail($id);

            $totalPrice = 0;

            $productIds = collect($request->items)->pluck('product_id');
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($request->items as $item) {
                $product = $products[$item['product_id']];
                $totalPrice += $item['qty'] * $product->price;
            }

            $purchase->update([
                'date' => $request->date,
                'total_price' => $totalPrice,
            ]);

            PurchaseItem::where('purchase_id', $purchase->id)->delete();

            foreach ($request->items as $item) {
                $product = $products[$item['product_id']];

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $product->price
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'data' => $purchase->load('items'),
                'message' => 'Purchase updated successfully'
            ], 200);

        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'data' => $th->getMessage(),
                'message' => 'Something wrong',
            ], 500);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $purchase = Purchase::with('items')->findOrFail($id);

            if (!$purchase) {
                return response()->json([
                    'status' => false,
                    'message' => 'Purchase not found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'data' => $purchase,
                'message' => 'Purchase detail showed succesfully'
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'data' => $th->getMessage(),
                'message' => 'Something Wrong'
            ], 500);
        }
    }

    public function list() : JsonResponse {
        try {
            $purchases = Purchase::with('items')->paginate(10);
            
            return response()->json([
                'status' => true,
                'data' => $purchases,
                'message' => 'Purchases showed succesfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'data' => $th->getMessage(),
                'message' => 'Something wrong',
            ], 500);
        }
    }

    public function destroy($id) : JsonResponse {
        DB::beginTransaction();

        try {
            $purchase = Purchase::findOrFail($id);
            $purchase->items()->delete();
            $purchase->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Purchase deleted successfully'
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'data' => $th->getMessage(),
                'message' => 'Something wrong',
            ], 500);
        }
    }

    public function purchases(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'product_id' => 'nullable|exists:products,id',
        ]);

        try {
            $result = DB::select(
                'CALL sp_report_purchases(?, ?, ?)',
                [
                    $request->start_date,
                    $request->end_date,
                    $request->product_id
                ]
            );

            return response()->json([
                'status' => true,
                'data' => $result
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch report',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
