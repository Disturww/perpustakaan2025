<!DOCTYPE html>
<html>
<head>
    <title>Register Berhasil</title>
</head>
<body>
    <h2>Data Registrasi Berhasil:</h2>
    <ul>
        <li>First Name: {{ $validated['first_name'] }}</li>
        <li>Last Name: {{ $validated['last_name'] }}</li>
        <li>Username: {{ $validated['username'] }}</li>
        <li>Email: {{ $validated['email'] }}</li>
        <li>Password: {{ $validated['password'] }}</li>
    </ul>
</body>
</html>