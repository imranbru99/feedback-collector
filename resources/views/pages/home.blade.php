@extends('layouts.app')

@section('title', 'Voicecard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Valencia</p>
        <h1>Voicecard</h1>
        <p>Voicecard collects a comment, a score, and the page it came from.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Voices</a>
        </div>
        <ul><li><strong>Comment</strong> — stored on each Feedback Collector record.</li><li><strong>Score</strong> — stored on each Feedback Collector record.</li><li><strong>Page</strong> — stored on each Feedback Collector record.</li><li><strong>Date</strong> — stored on each Feedback Collector record.</li></ul>
    </div>
</section>
@endsection
