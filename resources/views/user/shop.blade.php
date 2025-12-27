@extends('user.layouts.app')

@section('title', 'Shop')

@section('content')

<div style="display:grid; grid-template-columns:250px 1fr; gap:30px;">

    <aside>
        <h4>Categories</h4>
        <ul>
            <li>Category A</li>
            <li>Category B</li>
            <li>Category C</li>
        </ul>

        <h4 style="margin-top:30px;">Price Range</h4>
        <label><input type="checkbox"> $0 - $50</label><br>
        <label><input type="checkbox"> $50 - $100</label><br>
        <label><input type="checkbox"> $100+</label>
    </aside>

    <section>
        <h2>Our Collection Of Products</h2>

        <div style="margin:15px 0;">
            <input type="text" placeholder="Search an item..."
                   style="padding:8px; width:300px;">
        </div>

        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px;">

            @for($i = 1; $i <= 6; $i++)
                <div style="border:1px solid #e5e7eb; padding:10px;">
                    <div style="background:#e5e7eb; height:200px;"></div>
                    <h4>Product Name</h4>
                    <p>$120.00</p>
                    <a href="#">View Detail</a>
                </div>
            @endfor

        </div>
    </section>

</div>

@endsection
