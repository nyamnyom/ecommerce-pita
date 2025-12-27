<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index()
    {
        return view('user.shop');
    }

    public function category($slug)
    {
        return view('user.shop');
    }

    public function search()
    {
        return view('user.shop');
    }

    public function show($slug)
    {
        return view('user.product_detail');
    }

}
