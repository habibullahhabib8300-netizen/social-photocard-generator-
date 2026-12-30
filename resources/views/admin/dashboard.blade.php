@extends('layouts.app')
@section('content')
<main class="container">
    <h1>Admin dashboard</h1>
    @include('admin.nav')
    <div class="stats"><div class="stat">{{ $templateCount }}<span>Templates</span></div><div class="stat">{{ $userCount }}<span>Users</span></div><div class="stat">{{ $cardCount }}<span>Generated cards</span></div></div>
</main>
@endsection
