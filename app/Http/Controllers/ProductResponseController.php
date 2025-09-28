<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class ProductResponseController extends Controller
{
    public function index()
    {
        $products = Product::with("category")
            ->where("status", 1)
            ->get();

        $products->each(function ($product) {
            $product->image = url('storage/' . $product->image);
        });

        return response()->json($products, 200);
    }

    // public function addToCart(Request $request)
    // {
    //     try {

    //         $user = JWTAuth::parseToken()->authenticate();

    //         $validator = Validator::make($request->all(), [
    //             'product_id' => 'required|exists:products,id',
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'status' => 'error',
    //                 'errors' => $validator->errors(),
    //             ], 422);
    //         }

    //         // Check if item already in cart
    //         $existingCart = Cart::where('user_id', $user->id)
    //             ->where('product_id', $request->product_id)
    //             ->first();

    //         if ($existingCart) {
    //             $existingCart->quantity += 1;
    //             $existingCart->save();
    //         } else {
    //             $existingCart = Cart::create([
    //                 'user_id' => $user->id,
    //                 'product_id' => $request->product_id,
    //                 'quantity' => 1,
    //             ]);
    //         }

    //         return response()->json([
    //             'status' => 'success',
    //             'message' => 'Product added to cart successfully',
    //             'cart_item' => $existingCart,
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Something went wrong',
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }
}
