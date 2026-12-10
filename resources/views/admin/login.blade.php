<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Sign in · {{ setting('site_name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-body">
<form class="login" method="post" action="{{ route('admin.login.attempt') }}">
    @csrf
    <span class="dot big">{{ icon('leaf') }}</span>
    <h1>{{ setting('site_name') }}</h1>
    <p class="muted">Story Hub administration</p>
    @if($errors->any())<div class="flash bad">{{ $errors->first() }}</div>@endif
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
    <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
    <label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
    <button class="btn primary wide" type="submit">Sign in</button>
    <a class="muted center" href="{{ route('home') }}">← Back to the public site</a>
</form>
</body>
</html>
