@extends('user.layouts.app')

@section('title', 'Checkout')

@section('content')

<div style="display:grid; grid-template-columns:1fr 400px; gap:40px;">

    <section>
        <h2>Billing Details</h2>

        <input type="text" placeholder="Full Name" style="width:100%; padding:8px;"><br><br>
        <input type="text" placeholder="Address" style="width:100%; padding:8px;"><br><br>
        <input type="text" placeholder="Phone" style="width:100%; padding:8px;"><br><br>
        <input type="email" placeholder="Email" style="width:100%; padding:8px;">
    </section>

    <aside>
        <h3>Order Summary</h3>
        <p>Product Dummy x1 <span style="float:right">$100</span></p>
        <hr>
        <strong>Total <span style="float:right">$100</span></strong><br><br>
        <button style="width:100%;">Place Order</button>
    </aside>

</div>

@endsection
