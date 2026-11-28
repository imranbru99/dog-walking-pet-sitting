@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stridepaw provides solo dog walks, paired walks, midday drop-ins, overnight pet sitting, vacation care, and puppy potty breaks across central Seattle neighborhoods.</p>
        <div class="grid-3">
            @foreach([
                ['solo-walk','Solo Dog Walk','https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80'],
                ['paired-walk','Paired Walk','https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80'],
                ['drop-in-visit','Drop-In Visit','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
                ['overnight-sit','Overnight Pet Sit','https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=1600&q=80'],
                ['vacation-care','Vacation Care Package','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
                ['puppy-potty','Puppy Potty Break','https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=80'],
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
