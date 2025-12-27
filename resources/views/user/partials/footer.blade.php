<footer style="
    margin-top:60px;
    padding:40px 30px;
    background:#f9fafb;
    border-top:1px solid #e5e7eb;
">

    <div style="
        display:grid;
        grid-template-columns:repeat(4,1fr);
        gap:30px;
    ">

        {{-- BRAND --}}
        <div>
            <h4>Exclusive</h4>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                Simple store system.
            </p>
        </div>

        {{-- LINKS --}}
        <div>
            <h4>Quick Links</h4>
            <ul style="list-style:none; padding:0;">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('shop') }}">Shop</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>

        {{-- HELP --}}
        <div>
            <h4>Help</h4>
            <ul style="list-style:none; padding:0;">
                <li><a href="#">Payment</a></li>
                <li><a href="#">Shipping</a></li>
                <li><a href="#">Return</a></li>
            </ul>
        </div>

        {{-- CONTACT --}}
        <div>
            <h4>Contact</h4>
            <p>Email: support@example.com</p>
            <p>Phone: 08xxxxxxx</p>
        </div>

    </div>

    <hr style="margin:30px 0;">

    <div style="text-align:center; font-size:14px;">
        © {{ date('Y') }} Exclusive. All rights reserved.
    </div>

</footer>
