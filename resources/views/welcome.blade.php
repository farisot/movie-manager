<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>cinemas</title>
</head>
<body>
    <a href="{{ route('movies.create') }}">create a new movie</a>
    <a style="border: 1px" href="{{ route('cart.index') }}">view cart</a>
    <div>
        <table border="1px">
           <tr>
            <th>movie ID</th>
            <th>movie name</th>
            <th>movie category</th>
            <th>movie price</th>
            <th>movie edit</th>
            <th>movie delete</th>
           </tr>



            @foreach ($movies as $movie)
            <tr>
                <td>{{ $movie->id }}</td>
                <td>{{ $movie->name }}</td>
                <td>{{ $movie->category }}</td>
                <td>{{ $movie->price }}</td>
                <td><button><a href="{{ route('movies.edit', $movie) }}">edit</a></button></td>
                <td>
                    <form  action= "{{ route('movies.destory', $movie) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"> delete </button>
                    </form>
                </td>
                <td><button><a href="{{ route('movies.show', $movie) }}">more info</a></button></td>
            </tr>
            @endforeach


        </table>
    </div>

    {{ $movies->links() }}
</body>
</html>
