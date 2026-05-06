@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 400px; margin: 2rem auto; text-align: center;">
    <h2>Login Required</h2>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">
        You must be authenticated to access the Room Management System.
    </p>
    
    <div class="alert alert-warning" style="background: rgba(245, 158, 11, 0.1); border: 1px solid var(--warning); color: var(--warning); text-align: left; font-size: 0.875rem;">
        <strong>Note:</strong> No authentication system (like Laravel Breeze or UI) is installed yet. 
        Please install an authentication package to fully implement this feature.
    </div>

    <!-- Dummy form that doesn't actually log in, just for show -->
    <form action="#" method="GET">
        <div class="form-group" style="text-align: left;">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" placeholder="admin@example.com" disabled>
        </div>
        <div class="form-group" style="text-align: left;">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" placeholder="••••••••" disabled>
        </div>
        <button type="button" class="btn btn-primary" style="width: 100%;" disabled>Log In</button>
    </form>
</div>
@endsection
