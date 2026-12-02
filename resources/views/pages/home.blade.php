@extends('layouts.app')

@section('title', 'Rivalnote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Rivalnote</h1>
        <p>Rivalnote records what a rival changed, the date, and whether it matters to you.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Rivals</a>
        </div>
        <ul><li><strong>Rival</strong> — stored on each Competitor Watch record.</li><li><strong>Changed</strong> — stored on each Competitor Watch record.</li><li><strong>Date</strong> — stored on each Competitor Watch record.</li><li><strong>Matters</strong> — stored on each Competitor Watch record.</li></ul>
    </div>
</section>
@endsection
