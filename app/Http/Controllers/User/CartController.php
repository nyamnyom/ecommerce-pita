<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

class CartController extends Controller
{
    public function index()
    {
        return view('user.cart');
    }

    public function add(Request $request)
    {
        // logic add cart
        return back();
    }

    public function update(Request $request)
    {
        return back();
    }

    public function remove(Request $request)
    {
        return back();
    }

}
