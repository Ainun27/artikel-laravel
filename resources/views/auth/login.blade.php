<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="/css/auth.css">
</head>
<body>

<div class="auth-container">
    <h2>Login</h2>
    <form method="POST" action="/auth/login">
        @csrf
        <input type="email" name="email" placeholder="Email"><br>
        <input type="password" name="password" placeholder="Password"><br>
        <button type="submit">Login</button>
    </form>
    <p><a href="/">Balik home</a></p>
</div>

{{-- Alert Error atau Manual Alert --}}
@if ($errors->any())
    <script>
        alert(`{{ implode('\n', $errors->all()) }}`);
    </script>
@elseif (session('alert'))
    <script>
        alert("{{ session('alert') }}");
    </script>
@endif

</body>
</html>