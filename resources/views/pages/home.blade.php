@extends('layouts.app')

@section('title', 'Craftlane Vocational College')
@section('meta_description', 'Craftlane connects trade admissions, skilled trades diplomas, union apprenticeship pipelines, licensure exam prep, tool crib checkout, and workforce retraining on one ERP — so hours logs, mentor sign-offs, and supply fees stop living in separate job boxes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Craftlane<br>Vocational College</h1>
        <p>Craftlane connects trade admissions, skilled trades diplomas, union apprenticeship pipelines, licensure exam prep, tool crib checkout, and workforce retraining on one ERP — so hours logs, mentor sign-offs, and supply fees stop living in separate job boxes.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a trade skills assessment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse vocational pathways</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Craftlane offers trade admissions, skilled trades diplomas, apprenticeship partnerships, licensure exam preparation, tool crib and registrar desks, and workforce retraining across Columbus, Dublin, Westerville, Gahanna & Central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['trade-admissions','Trade Admissions','Trade aptitude with union routing.','https://images.unsplash.com/photo-1560250097-0b9352846a93?auto=format&fit=crop&w=1600&q=80'],
                ['skilled-diplomas','Skilled Trades Diplomas','Diploma rubrics journeymen audit.','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['apprenticeship-partners','Apprenticeship Partnerships','OJT hours mentors sign off online.','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Central Ohio learners choose Craftlane</h2>
        <p class="lede">A vocational college that treats trade intake, skilled diplomas, apprenticeships, licensure prep, tool cribs, and retraining as one journeyman record — not six union hall folders.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Trade intake with apprenticeship routing</h3>
                <p>Skills assessments and union orientation queue before the first shop week.</p>
            </div>
            <div class="panel">
                <h3>Diplomas tied to licensure checkpoints</h3>
                <p>Instructors and exam coaches share the same competency map registrars audit.</p>
            </div>
            <div class="panel">
                <h3>Tool crib hours beside apprentice logs</h3>
                <p>Mentors and shop leads reference one hours ledger.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Craftlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>1,960</strong> Active apprentices</div>
                    <div class="metric"><strong>$3.9M</strong> Program pipeline</div>
                    <div class="metric"><strong>142</strong> Union slots open</div>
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
