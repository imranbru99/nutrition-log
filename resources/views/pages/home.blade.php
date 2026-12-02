@extends('layouts.app')

@section('title', 'Plate')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Plate</h1>
        <p>Plate logs a meal with protein, plants, and whether it was cooked at home.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Plate</a>
        </div>
        <ul><li><strong>Meal</strong> — stored on each Nutrition Log record.</li><li><strong>Protein</strong> — stored on each Nutrition Log record.</li><li><strong>Had plants</strong> — stored on each Nutrition Log record.</li><li><strong>Cooked at home</strong> — stored on each Nutrition Log record.</li><li><strong>Note</strong> — stored on each Nutrition Log record.</li></ul>
    </div>
</section>
@endsection
