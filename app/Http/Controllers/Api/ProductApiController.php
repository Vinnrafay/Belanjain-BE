<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductApiController extends Controller
{
    public function index()
    {
        return response()->json(Product::latest()->paginate(20));
    }

    public function show($id)
    {
        return response()->json(Product::findOrFail($id));
    }
}