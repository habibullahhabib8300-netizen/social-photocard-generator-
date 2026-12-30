@extends('layouts.app')
@section('content')
@php($tagline = \App\Models\Setting::where('key', 'tagline')->value('value') ?: 'Choose a template, upload your photo, add a message, and download a sharp PNG card.')
<main class="container">
    <section class="hero">
        <div><h1>TURN YOUR PHOTO INTO A CARD.</h1><p>{{ $tagline }}</p><a class="btn" href="#templates">Choose a template</a></div>
        <div class="card" style="padding:30px;background:#ffdfd5"><strong style="font-size:40px">YOUR<br>PHOTO<br>HERE</strong></div>
    </section>
    <section id="templates" style="margin-top:80px"><h2>Choose a template</h2>
        @if($templates->isEmpty())<p>No templates are available yet. An admin can add templates from the dashboard.</p>@endif
        <div class="grid">
            @foreach($templates as $template)
                <a class="card" href="{{ route('generator.show', $template) }}">
                    <img src="{{ asset('storage/'.$template->image_path) }}" alt="{{ $template->name }}">
                    <div class="card-body"><h3>{{ $template->name }}</h3><span class="btn">Use template</span></div>
                </a>
            @endforeach
        </div>
    </section>
</main>
@endsection
