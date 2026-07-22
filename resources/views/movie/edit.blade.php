<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <form action="{{ route('movies.update',$movie) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name" name='name'>movie Name:</label>
        <input type="text" name="name" value="{{ old('name', $movie->name) }}">
        <br><br>
        <label for="category">moive Category:</label>
        <input type="text" name="category" id="" value="{{ old('category', $movie->category) }}">
        <br><br>
        <label for="price">Movie Price:</label>
        <input type="number" name="price" id="price" value="{{ old('price', $movie->price) }}">
        <br><br>
        <button style="background-color: #f1f1f1" type="submit">update movie!</button>
        </form>
</body>
</html>
