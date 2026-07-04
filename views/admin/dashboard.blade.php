<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard</title>
</head>

<body>
    <h1>Hello, Welcome to my blade template engine!</h1>
    <h1>Admin Dashboard</h1>
    <p>Welcome {{ $username }}></p>
    <p>Date: {{ $date }}</p>
    @if (10 > 2)
        <h1>ten greater then two</h1>
    @else
        <h1>ten less then two</h1>
    @endif
    {{-- users --}}
    <h1>Users:</h1>
    @foreach ($users as $user)
        <h2>Name: {{ $user }}</h2>
    @endforeach
    @php
        echo 10 + 2;
    @endphp
</body>

</html>
