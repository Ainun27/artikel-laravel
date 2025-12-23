<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="/css/auth.css">
</head>
<body>

<div class="auth-container">
    <h2>Register</h2>
    <form method="POST" action="/auth/register">
        @csrf
        <input type="text" name="name" placeholder="Nama"><br>
        <input type="email" name="email" placeholder="Email"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button type="submit">Register</button>
    </form>
    <p><a href="/auth/login">Sudah punya akun?</a></p>
    <p><a href="/">Balik home</a></p>
</div>

{{-- Alert Error atau Success --}}
@if ($errors->any())
    <script>
        alert(`{{ implode('\n', $errors->all()) }}`);
    </script>
@elseif (session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif

</body>
</html>