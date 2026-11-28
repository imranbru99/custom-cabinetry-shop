@extends('layouts.app')

@section('title', 'Grainwright Cabinetry')
@section('meta_description', 'Portland cabinetmakers who design, mill, finish, and install custom kitchens and built-ins — shop drawings, stain samples, and hardware pulls stay on the job from quote to punch.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Grainwright<br>Cabinetry</h1>
        <p>Portland cabinetmakers who design, mill, finish, and install custom kitchens and built-ins — shop drawings, stain samples, and hardware pulls stay on the job from quote to punch.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a design consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore cabinetry services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Grainwright builds custom kitchen cabinets, bathroom vanities, living-room built-ins, pantry millwork, office libraries, and hardware upgrades across Portland metro.</p>
        <div class="grid-3">
            @foreach([
                ['custom-kitchen','Custom Kitchen','Shop-drawn kitchens with finish lots tracked.','https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1600&q=80'],
                ['built-in-library','Built-In / Library','Shelving walls matched to room trim.','https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80'],
                ['bath-vanity','Bath Vanity','Stone-ready vanities with soft-close hardware.','https://images.unsplash.com/photo-1556909172-54557c7e4fb7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland homes choose Grainwright</h2>
        <p class="lede">Shop crews who treat drawings, finishes, and install days as one documented system — not a pile of sticky samples.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shop drawings first</h3>
                <p>Layouts and appliance clearances lock before lumber is cut.</p>
            </div>
            <div class="panel">
                <h3>Finish samples logged</h3>
                <p>Stain and paint lots stay attached to the job card.</p>
            </div>
            <div class="panel">
                <h3>Install crews scheduled</h3>
                <p>Delivery and hang days share one ERP calendar.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Grainwright ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Active shop jobs</div>
                    <div class="metric"><strong>$248k</strong> Install pipeline</div>
                    <div class="metric"><strong>7</strong> Kitchens in finish</div>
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
