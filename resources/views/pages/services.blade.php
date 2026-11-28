@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Leafrail runs weekly chef trays, CSA shares, custom mixes, seed starts, delivery routes, and tasting samples across the Portland metro.</p>
        <div class="grid-3">
            @foreach([
                ['chef-tray-standing','Chef Tray Standing Order','https://images.unsplash.com/photo-1622206151226-18ca2c9ab4a1?auto=format&fit=crop&w=1600&q=80'],
                ['csa-share','CSA Share','https://images.unsplash.com/photo-1584473457409-ae292b4daf1c?auto=format&fit=crop&w=1600&q=80'],
                ['custom-mix-grow','Custom Mix Grow','https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=1600&q=80'],
                ['chef-sample-box','Chef Sample Box','https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=1600&q=80'],
                ['metro-delivery','Metro Delivery Route','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80'],
                ['seed-start-batch','Seed Start Batch','https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80'],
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
