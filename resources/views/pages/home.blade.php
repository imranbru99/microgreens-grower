@extends('layouts.app')

@section('title', 'Leafrail Microgreens')
@section('meta_description', 'LED-grown microgreen trays and chef boxes for Portland kitchens — pea shoots, radish, sunflower, and custom mixes tracked from seed density to delivery window.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Leafrail<br>Microgreens</h1>
        <p>LED-grown microgreen trays and chef boxes for Portland kitchens — pea shoots, radish, sunflower, and custom mixes tracked from seed density to delivery window.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a chef sample</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View grow programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Leafrail runs weekly chef trays, CSA shares, custom mixes, seed starts, delivery routes, and tasting samples across the Portland metro.</p>
        <div class="grid-3">
            @foreach([
                ['chef-tray-standing','Chef Tray Standing Order','Weekly cut trays sized for garnish and salad programs.','https://images.unsplash.com/photo-1622206151226-18ca2c9ab4a1?auto=format&fit=crop&w=1600&q=80'],
                ['csa-share','CSA Share','Biweekly home shares with rotating mixes.','https://images.unsplash.com/photo-1584473457409-ae292b4daf1c?auto=format&fit=crop&w=1600&q=80'],
                ['custom-mix-grow','Custom Mix Grow','Chef-specified blends locked to a flavor target.','https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland kitchens choose Leafrail</h2>
        <p class="lede">Consistent cut weight, clean trays, and delivery windows that match prep — not surplus greens that wilt before service.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Cut-to-order trays</h3>
                <p>We harvest against your weekly standing order so texture holds through dinner service.</p>
            </div>
            <div class="panel">
                <h3>Seed-lot transparency</h3>
                <p>ERP lot notes track seed density, light hours, and harvest dates for every SKU.</p>
            </div>
            <div class="panel">
                <h3>Chef + CSA sync</h3>
                <p>Restaurant boxes and home CSA shares pull from the same inventory so nothing is double-promised.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Leafrail ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Active trays</div>
                    <div class="metric"><strong>$68k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Standing accounts</div>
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
