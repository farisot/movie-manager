<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>lets create a movie!</h1>

    <form action="/movies" method="POST">
        @csrf
        <label for="name" name='name'>movie Name:</label>
        <input type="text" name="name">
        <br><br>
        <label for="category">moive Category:</label>
        <input type="text" name="category" id="">
        <br><br>
        <label for="price">Movie Price:</label>
        <input type="number" name="price" id="price">
        <br><br>
        <button style="background-color: #f1f1f1" type="submit">Create movie!</button>
    </form>
</body>
</html>
