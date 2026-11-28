@extends('layouts.app')

@section('title', 'Stridepaw Care')
@section('meta_description', 'Neighborhood walks, midday drop-ins, and overnight sits for Seattle pets — every visit with a photo report so you know the day went well.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Stridepaw<br>Care</h1>
        <p>Neighborhood walks, midday drop-ins, and overnight sits for Seattle pets — every visit with a photo report so you know the day went well.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a meet & greet</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View walking & sitting</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stridepaw provides solo dog walks, paired walks, midday drop-ins, overnight pet sitting, vacation care, and puppy potty breaks across central Seattle neighborhoods.</p>
        <div class="grid-3">
            @foreach([
                ['solo-walk','Solo Walk','Focused neighborhood walks with reports.','https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80'],
                ['drop-in-visit','Drop-In Visit','Feeding, litter, play, and meds.','https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80'],
                ['overnight-sit','Overnight Sit','In-home overnight care.','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Seattle trusts Stridepaw</h2>
        <p class="lede">Sitters who follow key protocols, send visit photos, and keep medication notes accurate — tracked like a real care schedule.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Visit reports</h3>
                <p>Photos and notes after walks and drop-ins.</p>
            </div>
            <div class="panel">
                <h3>Key protocols</h3>
                <p>Secure key handling with logged access.</p>
            </div>
            <div class="panel">
                <h3>ERP-run routes</h3>
                <p>Walk windows, sits, and invoices on one client record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Stridepaw ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Walks/week</div>
                    <div class="metric"><strong>$27k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Active sits</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
