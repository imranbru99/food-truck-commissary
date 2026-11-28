@extends('layouts.app')

@section('title', 'Bayprep Commissary Kitchen')
@section('meta_description', 'Shared kitchens, cold storage lockers, and truck bays for East Bay fleets — health-permit-ready prep with ERP-tracked station bookings and bay leases.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Bayprep<br>Commissary</h1>
        <p>Shared kitchens, cold storage lockers, and truck bays for East Bay fleets — health-permit-ready prep with ERP-tracked station bookings and bay leases.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve kitchen hours</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See commissary services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bayprep offers shared commissary kitchens, cold storage, dry lockers, overnight truck bays, permit support packets, and event staging for Bay Area food trucks.</p>
        <div class="grid-3">
            @foreach([
                ['prep-station-hours','Prep Station Hours','Bookable shared kitchen blocks.','https://images.unsplash.com/photo-1565123409695-7b5ef63a2efb?auto=format&fit=crop&w=1600&q=80'],
                ['cold-storage-locker','Cold Storage Locker','Labeled cold lockers for fleets.','https://images.unsplash.com/photo-1556911220-bff31c5750ea?auto=format&fit=crop&w=1600&q=80'],
                ['truck-bay-lease','Truck Bay Lease','Overnight and monthly bay access.','https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Bayprep</h2>
        <p class="lede">Oakland commissary ops who treat prep stations, cold lockers, and truck bays as one scheduling system for mobile kitchens.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Bookable prep stations</h3>
                <p>Hour blocks with cleanup checklists and badge access.</p>
            </div>
            <div class="panel">
                <h3>Cold + dry lockers</h3>
                <p>Labeled storage so fleets do not share mystery crates.</p>
            </div>
            <div class="panel">
                <h3>ERP bay leases</h3>
                <p>Truck bays, permits, and invoices live on one board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Bayprep ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>86</strong> Booked hours</div>
                    <div class="metric"><strong>$72k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Truck bays</div>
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
