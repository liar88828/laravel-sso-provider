<!DOCTYPE html>
<html>
<head>
    <title>Authorize Application</title>
</head>
<body>
<h1>{{ $client->name }} wants to access your account</h1>
<p>User: {{ $user->name }}</p>

<form method="POST" action="{{ route('passport.authorizations.approve') }}">
    @csrf
    <input type="hidden" name="state" value="{{ request('state') }}">
    <button type="submit">Authorize</button>
</form>

<form method="POST" action="{{ route('passport.authorizations.deny') }}">
    @csrf
    <input type="hidden" name="state" value="{{ request('state') }}">
    <button type="submit">Cancel</button>
</form>
</body>
</html>
