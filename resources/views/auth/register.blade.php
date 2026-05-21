<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>Reģistrēties</h1>

<form action="/register" method="POST">
    @csrf
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <label for="name">Vārds</label>
    <input id="name" name="name" required>

    <label for="email">E-pasts</label>
    <input id="email" name="email" type="email" required>

    <label for="password">Parole</label>
    <input id="password" name="password" type="password" required>

    <label for="password_confirmation">Apstiprini paroli</label>
    <input id="password_confirmation" name="password_confirmation" type="password" required>

    <button type="submit">Reģistrēties</button>
</form>

</body>
</html>
