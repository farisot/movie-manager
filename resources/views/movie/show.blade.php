<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body style="padding: 30px">


    <h2>NAME: {{ $movie->name }}</h2>

    <h3>CATEGORY: {{ $movie->category }}</h3>
    <p>PRICE$$$: {{ $movie->price }}</p>

    <br><br>
    <form method="POST" action="{{ route('cart.store', $movie) }}">
        @csrf
        <button type="submit">add to cart!</button>
    </form>
</body>
</html>
