@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Breathara provides pulmonology consults, PFT boards, asthma-COPD pathways, bronchoscopy, oxygen evaluation, and sleep referrals across Metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['pulmonology-consult','Pulmonology Consult','https://images.unsplash.com/photo-1535294435445-d7249524ef2e?auto=format&fit=crop&w=1600&q=80'],
                ['pft-board','PFT Board','https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1600&q=80'],
                ['asthma-copd-pathway','Asthma-COPD Pathway','https://images.unsplash.com/photo-1536935338788-846bb9981813?auto=format&fit=crop&w=1600&q=80'],
                ['bronchoscopy','Bronchoscopy','https://images.unsplash.com/photo-1537519642618-2695fc790e07?auto=format&fit=crop&w=1600&q=80'],
                ['oxygen-evaluation','Oxygen Evaluation','https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?auto=format&fit=crop&w=1600&q=80'],
                ['sleep-referral','Sleep Referral','https://images.unsplash.com/photo-1540946485063-a40bc277dc44?auto=format&fit=crop&w=1600&q=80'],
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
