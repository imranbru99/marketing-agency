@extends('layouts.app')

@section('title', 'Northloom Agency')
@section('meta_description', 'Chicago marketing for brands that need positioning, campaign systems, and creative that survives the boardroom — tracked from brief to launch in one ops stack.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Northloom<br>Agency</h1>
        <p>Chicago marketing for brands that need positioning, campaign systems, and creative that survives the boardroom — tracked from brief to launch in one ops stack.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a strategy workshop</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View agency services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Northloom handles brand strategy, campaign creative, go-to-market launches, content systems, workshop facilitation, and retainer marketing ops across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['brand-strategy','Brand Strategy','Positioning and messaging that leadership can defend.','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['campaign-creative','Campaign Creative','Multi-channel kits ready to ship.','https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1600&q=80'],
                ['marketing-retainer','Marketing Retainer','Scoped monthly capacity with clear caps.','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago brands hire Northloom</h2>
        <p class="lede">Strategists who treat messaging, creative, and measurement as one system — not three disconnected decks.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Positioning first</h3>
                <p>We clarify who you are for before building campaigns that shout into the void.</p>
            </div>
            <div class="panel">
                <h3>Campaign systems</h3>
                <p>Briefs, assets, and launch checklists live on one project record for clients and creatives.</p>
            </div>
            <div class="panel">
                <h3>ERP-run retainers</h3>
                <p>Scopes, invoices, and workshop dates stay aligned so retainers do not drift.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Northloom ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Active retainers</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Asset packs</div>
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
