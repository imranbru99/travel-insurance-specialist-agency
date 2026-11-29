@extends('layouts.app')

@section('title', 'Voyaguard Travel Cover')
@section('meta_description', 'Austin travel insurance with policy boards, claim windows, and trip-file notes — so every cover file is ready before departure.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Voyaguard<br>Travel Cover</h1>
        <p>Austin travel insurance with policy boards, claim windows, and trip-file notes — so every cover file is ready before departure.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Get a policy quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse cover options</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Voyaguard specializes in trip cancellation cover, medical travel insurance, adventure add-ons, annual multi-trip policies, group covers, and claim advocacy across Central Texas travelers.</p>
        <div class="grid-3">
            @foreach([
                ['trip-cancellation','Trip Cancellation','Trip files with clear status.','https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?auto=format&fit=crop&w=1600&q=80'],
                ['medical-travel-cover','Medical Travel Cover','Destination-ready riders.','https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80'],
                ['claim-advocacy','Claim Advocacy','Document boards that stick.','https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin books Voyaguard</h2>
        <p class="lede">A travel insurance desk that treats policies, claims, and trip files as one ops board — not scattered PDFs.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Policies you can follow</h3>
                <p>Cover status and renewals live on the job board.</p>
            </div>
            <div class="panel">
                <h3>Forms on inventory</h3>
                <p>Print packs decrement against open intakes.</p>
            </div>
            <div class="panel">
                <h3>ERP-run claims</h3>
                <p>Claim notes, invoices, and appointments share one system.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Voyaguard ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>41</strong> Policies this week</div>
                    <div class="metric"><strong>$76k</strong> Premiums</div>
                    <div class="metric"><strong>11</strong> Open claims</div>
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
