@extends('user.layouts.app')

@section('title', 'Product Detail')

@section('content')

<div style="display:grid; grid-template-columns:1fr 1fr; gap:40px;">

    <div style="background:#e5e7eb; height:400px;"></div>

    <div>
        <h2>Product Name</h2>
        <p>⭐⭐⭐⭐☆ (120 Reviews)</p>
        <h3>$199.00</h3>

        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>

        <label>Quantity</label><br>
        <input type="number" value="1" min="1"><br><br>

        <button>Add to Cart</button>
    </div>

</div>

@endsection
