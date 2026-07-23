<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>

<h1>Login Admin BaliBaliGoTrip</h1>

@if ($errors->any())
    <div style="color:red;">
        {{ $errors->first() }}
    </div>
@endif

<form action="{{ route('admin.authenticate') }}" method="POST">
    @csrf

    <p>
        Email
        <br>
        <input type="email" name="email" required>
    </p>

    <p>
        Password
        <br>
        <input type="password" name="password" required>
    </p>

    <button type="submit">
        Login
    </button>

</form>

</body>
</html>