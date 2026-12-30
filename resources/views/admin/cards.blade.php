@extends('layouts.app')
@section('content')
<main class="container"><h1>Generated cards</h1>@include('admin.nav')
<table class="table"><thead><tr><th>ID</th><th>User</th><th>Template</th><th>Date</th><th>Download</th></tr></thead><tbody>@foreach($cards as $card)<tr><td>{{ $card->id }}</td><td>{{ $card->user?->email ?? 'Guest' }}</td><td>{{ $card->template?->name ?? 'Deleted' }}</td><td>{{ $card->created_at->format('Y-m-d') }}</td><td><a class="btn" href="{{ route('admin.cards.download',$card) }}">Download</a></td></tr>@endforeach</tbody></table>{{ $cards->links() }}</main>
@endsection
