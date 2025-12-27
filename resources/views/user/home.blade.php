@extends('user.layouts.app')

@section('title', 'Home')

@section('content')

<section style="margin-bottom:50px;">
    <div style="background:#e5e7eb; padding:80px 20px; text-align:center;">
        <h1>Crafting Comfort, Redefining Spaces</h1>
        <p>Your Home, Your Signature Style</p>

        <form action="#" method="GET" style="margin-top:20px;">
            <input type="text" placeholder="Search an item..."
                   style="padding:10px; width:300px;">
            <button type="submit" style="padding:10px;">Search</button>
        </form>
    </div>
</section>

<section>
    <h2>Featured Products</h2>

    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-top:20px;">

        {{-- CARD 1 --}}
        <div style="border:1px solid #e5e7eb; padding:10px;">
            <div style="background:#e5e7eb; height:200px;"></div>
            <h4>Product Name</h4>
            <p>$120.00</p>
            <a href="#">View Detail</a>
        </div>

        {{-- CARD 2 --}}
        <div style="border:1px solid #e5e7eb; padding:10px;">
            <div style="background:#e5e7eb; height:200px;"></div>
            <h4>Product Name</h4>
            <p>$150.00</p>
            <a href="#">View Detail</a>
        </div>

        {{-- CARD 3 --}}
        <div style="border:1px solid #e5e7eb; padding:10px;">
            <div style="background:#e5e7eb; height:200px;"></div>
            <h4>Product Name</h4>
            <p>$180.00</p>
            <a href="#">View Detail</a>
        </div>

        {{-- CARD 4 --}}
        <div style="border:1px solid #e5e7eb; padding:10px;">
            <div style="background:#e5e7eb; height:200px;"></div>
            <h4>Product Name</h4>
            <p>$200.00</p>
            <a href="#">View Detail</a>
        </div>

    </div>
</section>

@endsection
