@extends('layout.defaultLayout')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>

<body>
    @section('content')
    <h1>Hello {{ $name }}</h1>
    @endsection
</body>

</html>