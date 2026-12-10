@extends('layouts.admin')
@section('title', 'My account')
@section('heading', 'My account')

@section('content')
<form class="panel form" method="post" action="{{ route('admin.account.update') }}" style="max-width:640px">
    @csrf @method('PUT')
    <div class="cols">
        <label class="span2">Name<input name="name" value="{{ old('name', $user->name) }}" required></label>
        <label class="span2">Email (your sign-in)<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
    </div>
    <h3>Change password</h3>
    <p class="muted">Leave these empty to keep your current password.</p>
    <div class="cols">
        <label class="span2">Current password<input type="password" name="current_password" autocomplete="current-password"></label>
        <label>New password (8+ characters)<input type="password" name="password" autocomplete="new-password"></label>
        <label>Repeat new password<input type="password" name="password_confirmation" autocomplete="new-password"></label>
    </div>
    <div class="btn-row"><button class="btn primary" type="submit">Save account</button></div>
</form>
@endsection
