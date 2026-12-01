@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Craftlane offers trade admissions, skilled trades diplomas, apprenticeship partnerships, licensure exam preparation, tool crib and registrar desks, and workforce retraining across Columbus, Dublin, Westerville, Gahanna & Central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['trade-admissions','Trade Admissions','https://images.unsplash.com/photo-1560250097-0b9352846a93?auto=format&fit=crop&w=1600&q=80'],
                ['skilled-diplomas','Skilled Trades Diplomas','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['apprenticeship-partners','Apprenticeship Partnerships','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['licensure-prep','Licensure Exam Prep','https://images.unsplash.com/photo-1521737711868-8c533ee5b48f?auto=format&fit=crop&w=1600&q=80'],
                ['tool-crib-registrar','Tool Crib & Registrar','https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=80'],
                ['workforce-retraining','Workforce Retraining','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=1600&q=80'],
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
