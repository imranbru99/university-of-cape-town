@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Capetownspan offers Table Mountain Skills Diagnostic, Data Science Coaching, Field Journal Review Block, Harbor Lab Studio, Cape Scholar Cohort, and Chair Progress Review across Cape Town, Stellenbosch, Somerset West, Khayelitsha & Western Cape Metro.</p>
        <div class="grid-3">
            @foreach([
                ['table-mountain-skills-diagnostic','Table Mountain Skills Diagnostic','https://images.unsplash.com/photo-1507676180334-d03757bfdc3c?auto=format&fit=crop&w=1600&q=80'],
                ['data-science-coaching','Data Science Coaching','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['field-journal-review-block','Field Journal Review Block','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['harbor-lab-studio','Harbor Lab Studio','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['cape-scholar-cohort','Cape Scholar Cohort','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['chair-progress-review','Chair Progress Review','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
