<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.sidebar{
    width:230px;
    background:#1f2933;
    min-height:100vh;
    color:#fff;
}

.sidebar a{
    color:#fff;
    padding:12px;
    display:block;
    text-decoration:none;
    border-radius:6px;
}

.sidebar a:hover{
    background:#374151;
}

.header{
    background:#fff;
    padding:15px;
    border-bottom:1px solid #ddd;
}

.card{
    border:none;
    border-radius:12px;
}

</style>

</head>

<body>

<div class="d-flex">

<!-- Sidebar -->
<div class="sidebar p-3">

<h4 class="text-center mb-3">Dashboard</h4>

<hr>

<a href="{{ route('dashboard') }}">Home</a>

<a href="{{ route('dashboard',['section'=>'articles']) }}">Articles</a>

@if(auth()->user()->role=='admin')
<a href="{{ route('dashboard',['section'=>'users']) }}">Users</a>
@endif

<a href="{{ route('dashboard',['section'=>'profile']) }}">Profile</a>

<hr>

<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="btn btn-danger w-100 mt-2">Logout</button>
</form>

</div>


<!-- Main -->
<div class="flex-grow-1">

<div class="header d-flex justify-content-between">

<h5>Control Panel</h5>

<b>{{ auth()->user()->name }}</b>

</div>


<div class="container py-4">

@switch($section)

@case('articles')
@include('page.articles')
@break

@case('users')
@include('page.users')
@break

@case('profile')
@include('page.profile')
@break

@default

<div class="card p-4 shadow-sm">

<h4>Welcome {{ auth()->user()->name }}</h4>

<p class="mt-2">You can manage:</p>

<ul>
<li>Articles</li>

@if(auth()->user()->role=='admin')
<li>Users</li>
@endif
</ul>

</div>

@endswitch

</div>

</div>

</div>

</body>
</html>
