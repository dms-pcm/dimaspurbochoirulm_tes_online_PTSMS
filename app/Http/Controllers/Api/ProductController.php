<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function store(Request $request) : JsonResponse {
        $request->validate([
            'name' => 'required',
            'price' => 'required'
        ]);

        DB::beginTransaction();

        try {
            $product = Product::create([
                'name' => $request->name,
                'price' => $request->price
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'data' => $product,
                'message' => 'Product created succesfully'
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

    public function update(Request $request, $id) : JsonResponse {
        $request->validate([
            'name' => 'required',
            'price' => 'required'
        ]);

        DB::beginTransaction();

        try {
            $product = Product::whereId($id)->first();

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $product->update([
                'name' => $request->name,
                'price' => $request->price
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'data' => $product,
                'message' => 'Product updated succesfully'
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

    public function list() : JsonResponse {
        try {
            $product = Product::paginate(10);
            
            return response()->json([
                'status' => true,
                'data' => $product,
                'message' => 'Product showed succesfully'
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
            $product = Product::whereId($id)->first();

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $product->delete();

            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Product deleted succesfully'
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
}
