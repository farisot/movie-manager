<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body style="padding: 30px">
    <h1 style="color: royalblue">CART</h1>
    <br><br>
    @foreach ($cart as $cart)

    <p style="border: 1px solid black">{{ $cart->movie->name }}</p>

    @endforeach

    <p>total: {{ $total }}</p>

    <script>
        const total = @json($total);

        document.body.insertAdjacentHTML('beforeend', `
            <div id="total-modal" style="
                position: fixed; inset: 0; z-index: 9999;
                display: grid; place-items: center;
                background: rgba(7, 10, 24, .72);
                backdrop-filter: blur(10px);
                font-family: Arial, sans-serif;
            ">
                <div style="
                    width: min(390px, calc(100% - 40px));
                    padding: 42px 32px;
                    text-align: center;
                    color: white;
                    border: 1px solid rgba(255,255,255,.2);
                    border-radius: 28px;
                    background: linear-gradient(135deg, #191936, #46205f);
                    box-shadow: 0 25px 80px rgba(0,0,0,.5);
                ">
                    <div style="font-size: 46px;">&#127916;</div>
                    <p style="margin: 18px 0 8px; color: #d7caff; font-size: 15px;">
                        Your movie cart total
                    </p>
                    <h1 style="margin: 0; font-size: 48px; color: #ffffff;">
                        $${total}
                    </h1>
                    <button onclick="document.getElementById('total-modal').remove()" style="
                        margin-top: 28px; padding: 13px 30px;
                        border: 0; border-radius: 999px;
                        background: #ffce5c; color: #241528;
                        font-weight: bold; font-size: 15px; cursor: pointer;
                    ">
                        Awesome!
                    </button>
                </div>
            </div>
        `);
    </script>

    <a href="{{ route('index') }}">home</a>


</body>
</html>
