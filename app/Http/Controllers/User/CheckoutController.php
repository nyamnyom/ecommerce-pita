<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

class CheckoutController extends Controller
{
    public function index()
    {
        return view('user.checkout');
    }

    public function process(Request $request)
    {
        // simpan order
        return redirect()->route('home')->with('success', 'Order berhasil');
    }
}
