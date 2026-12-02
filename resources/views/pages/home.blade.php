@extends('layouts.app')

@section('title', 'Revenueline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Revenueline</h1>
        <p>Revenueline records money in for a date, the source, and the amount.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Revenue</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Revenue Tracker record.</li><li><strong>Source</strong> — stored on each Revenue Tracker record.</li><li><strong>Amount</strong> — stored on each Revenue Tracker record.</li><li><strong>Note</strong> — stored on each Revenue Tracker record.</li></ul>
    </div>
</section>
@endsection
