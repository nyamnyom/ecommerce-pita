@extends('user.layouts.app')

@section('title', 'Cart')

@section('content')

<h2>Shopping Cart</h2>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Subtotal</th>
        <th></th>
    </tr>

    <tr>
        <td>Product Dummy</td>
        <td>$100</td>
        <td><input type="number" value="1"></td>
        <td>$100</td>
        <td><button>Remove</button></td>
    </tr>
</table>

<div style="margin-top:30px; text-align:right;">
    <strong>Total: $100</strong><br><br>
    <a href="{{ route('checkout') }}">Proceed to Checkout</a>
</div>

@endsection
