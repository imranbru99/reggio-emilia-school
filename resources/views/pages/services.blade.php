@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Atelierpath offers Play Visit, Reggio Enrollment, Atelier Project Studio, Parent Documentation Review, Extended Day Care, and Summer Exploration across Portland, Beaverton, Lake Oswego, Gresham & Metro.</p>
        <div class="grid-3">
            @foreach([
                ['play-visit','Play Visit','https://images.unsplash.com/photo-1587651257900-6c2171637c51?auto=format&fit=crop&w=1600&q=80'],
                ['reggio-enrollment','Reggio Enrollment','https://images.unsplash.com/photo-1544776191772-fa72bf94003b?auto=format&fit=crop&w=1600&q=80'],
                ['atelier-project-studio','Atelier Project Studio','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
                ['parent-documentation-review','Parent Documentation Review','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['extended-day-care','Extended Day Care','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80'],
                ['summer-exploration','Summer Exploration','https://images.unsplash.com/photo-1516629744875-9da4a9110a4b?auto=format&fit=crop&w=1600&q=80'],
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
