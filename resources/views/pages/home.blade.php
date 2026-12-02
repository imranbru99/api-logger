@extends('layouts.app')

@section('title', 'Apilog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Osaka</p>
        <h1>Apilog</h1>
        <p>Apilog stores a call: the path, the status code, and the time it took.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">API log</a>
        </div>
        <ul><li><strong>Path</strong> — stored on each API Logger record.</li><li><strong>Status</strong> — stored on each API Logger record.</li><li><strong>Milliseconds</strong> — stored on each API Logger record.</li><li><strong>When</strong> — stored on each API Logger record.</li></ul>
    </div>
</section>
@endsection
