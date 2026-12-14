@extends('layouts.public')

@push('styles')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@graph": [
        {
            "@@type": "Organization",
            "@@id": "{{ url('/') }}#organization",
            "name": "LimoSchedule",
            "url": "{{ url('/') }}",
            "logo": "{{ url('public/logo/logo-dark.png') }}",
            "contactPoint": {
                "@@type": "ContactPoint",
                "contactType": "customer service",
                "email": "support@limoschedule.com",
                "telephone": "+923460820722"
            }
        },
        {
            "@@type": "WebSite",
            "@@id": "{{ url('/') }}#website",
            "name": "LimoSchedule",
            "url": "{{ url('/') }}",
            "publisher": { "@@id": "{{ url('/') }}#organization" }
        },
        {
            "@@type": "Person",
            "name": "Younas",
            "jobTitle": "Chief Executive Officer",
            "description": "Leads LimoSchedule's strategy and vision for transportation businesses worldwide.",
            "image": "{{ url('public/assets/images/team/team-younas.jpg') }}",
            "worksFor": { "@@id": "{{ url('/') }}#organization" }
        },
        {
            "@@type": "Person",
            "name": "Ayesha Rahman",
            "jobTitle": "Customer Success Manager",
            "description": "Helps transportation businesses get the most out of the LimoSchedule platform.",
            "image": "{{ url('public/assets/images/team/team-ayesha-rahman.jpg') }}",
            "worksFor": { "@@id": "{{ url('/') }}#organization" }
        },
        {
            "@@type": "Person",
            "name": "Emily Carter",
            "jobTitle": "Marketing & Growth Manager",
            "description": "Drives marketing and growth strategy for LimoSchedule.",
            "image": "{{ url('public/assets/images/team/team-emily-carter.jpg') }}",
            "worksFor": { "@@id": "{{ url('/') }}#organization" }
        },
        {
            "@@type": "Person",
            "name": "Sophia Anderson",
            "jobTitle": "Business Development Executive",
            "description": "Builds partnerships and new business opportunities for LimoSchedule.",
            "image": "{{ url('public/assets/images/team/team-sophia-anderson.jpg') }}",
            "worksFor": { "@@id": "{{ url('/') }}#organization" }
        },
        {
            "@@type": "Person",
            "name": "Omar Hassan",
            "jobTitle": "Lead Software Engineer",
            "description": "Leads engineering on the LimoSchedule booking platform.",
            "image": "{{ url('public/assets/images/team/team-omar-hassan.jpg') }}",
            "worksFor": { "@@id": "{{ url('/') }}#organization" }
        },
        {
            "@@type": "Person",
            "name": "Michael Thompson",
            "jobTitle": "Sales & Partnerships Manager",
            "description": "Manages sales and partnership relationships for LimoSchedule.",
            "image": "{{ url('public/assets/images/team/team-michael-thompson.jpg') }}",
            "worksFor": { "@@id": "{{ url('/') }}#organization" }
        },
        {
            "@@type": "FAQPage",
            "mainEntity": [
                { "@@type": "Question", "name": "How can I get in touch with the LimoSchedule team?", "acceptedAnswer": { "@@type": "Answer", "text": "You can reach the LimoSchedule team by email at support@limoschedule.com, by phone, through the contact form, or via WhatsApp." } },
                { "@@type": "Question", "name": "Who do I contact for a demo or general questions?", "acceptedAnswer": { "@@type": "Answer", "text": "Use the contact page to request a demo or ask a general question, or explore the live demo directly to see the platform first." } }
            ]
        }
    ]
}
</script>
@endpush

@section('no_footer_cta', '1')

@section('content')

@include('partials.brand._page-hero', [
    'crumbs' => [['Home', url('/')], ['Team', null]],
    'eyebrow' => 'Our team',
    'title' => 'The people behind',
    'shine' => 'your booking platform.',
    'lead' => 'A focused team building and supporting technology for transportation businesses &mdash; and helping every customer launch fast.',
    'primary' => ['Talk to Our Team', route('contact')],
    'secondary' => ['We are hiring', route('careers')],
    'proof' => [],
])


<!-- ═══════════════════════════════════════════════════════════════
     TEAM GRID
═══════════════════════════════════════════════════════════════ -->
<section class="relative py-20 lg:py-24 overflow-hidden" style="background: #F8FAFC;">
    <div class="relative z-10 max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <article class="rounded-2xl overflow-hidden" style="background: rgba(15,23,42,0.03); border: 1px solid rgba(15,23,42,0.108);">
                <div class="aspect-square overflow-hidden">
                    <img src="{{ asset('public/assets/images/team/team-younas.jpg') }}" alt="Younas, Chief Executive Officer at LimoSchedule" width="1254" height="1254" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="p-6">
                    <h2 class="text-slate-900 text-[17px] font-bold mb-1">Younas</h2>
                    <div class="text-blue-600 text-[12.5px] font-semibold mb-3">Chief Executive Officer</div>
                    <p class="text-slate-600 text-[13.5px] leading-relaxed">Leads LimoSchedule&rsquo;s strategy and vision for transportation businesses worldwide.</p>
                </div>
            </article>

            <article class="rounded-2xl overflow-hidden" style="background: rgba(15,23,42,0.03); border: 1px solid rgba(15,23,42,0.108);">
                <div class="aspect-square overflow-hidden">
                    <img src="{{ asset('public/assets/images/team/team-ayesha-rahman.jpg') }}" alt="Ayesha Rahman, Customer Success Manager at LimoSchedule" width="1268" height="1241" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="p-6">
                    <h2 class="text-slate-900 text-[17px] font-bold mb-1">Ayesha Rahman</h2>
                    <div class="text-blue-600 text-[12.5px] font-semibold mb-3">Customer Success Manager</div>
                    <p class="text-slate-600 text-[13.5px] leading-relaxed">Helps transportation businesses get the most out of the LimoSchedule platform.</p>
                </div>
            </article>

            <article class="rounded-2xl overflow-hidden" style="background: rgba(15,23,42,0.03); border: 1px solid rgba(15,23,42,0.108);">
                <div class="aspect-square overflow-hidden">
                    <img src="{{ asset('public/assets/images/team/team-emily-carter.jpg') }}" alt="Emily Carter, Marketing and Growth Manager at LimoSchedule" width="1254" height="1254" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="p-6">
                    <h2 class="text-slate-900 text-[17px] font-bold mb-1">Emily Carter</h2>
                    <div class="text-blue-600 text-[12.5px] font-semibold mb-3">Marketing &amp; Growth Manager</div>
                    <p class="text-slate-600 text-[13.5px] leading-relaxed">Drives marketing and growth strategy for LimoSchedule.</p>
                </div>
            </article>

            <article class="rounded-2xl overflow-hidden" style="background: rgba(15,23,42,0.03); border: 1px solid rgba(15,23,42,0.108);">
                <div class="aspect-square overflow-hidden">
                    <img src="{{ asset('public/assets/images/team/team-sophia-anderson.jpg') }}" alt="Sophia Anderson, Business Development Executive at LimoSchedule" width="1254" height="1254" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="p-6">
                    <h2 class="text-slate-900 text-[17px] font-bold mb-1">Sophia Anderson</h2>
                    <div class="text-blue-600 text-[12.5px] font-semibold mb-3">Business Development Executive</div>
                    <p class="text-slate-600 text-[13.5px] leading-relaxed">Builds partnerships and new business opportunities for LimoSchedule.</p>
                </div>
            </article>

            <article class="rounded-2xl overflow-hidden" style="background: rgba(15,23,42,0.03); border: 1px solid rgba(15,23,42,0.108);">
                <div class="aspect-square overflow-hidden">
                    <img src="{{ asset('public/assets/images/team/team-omar-hassan.jpg') }}" alt="Omar Hassan, Lead Software Engineer at LimoSchedule" width="1254" height="1254" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="p-6">
                    <h2 class="text-slate-900 text-[17px] font-bold mb-1">Omar Hassan</h2>
                    <div class="text-blue-600 text-[12.5px] font-semibold mb-3">Lead Software Engineer</div>
                    <p class="text-slate-600 text-[13.5px] leading-relaxed">Leads engineering on the LimoSchedule booking platform.</p>
                </div>
            </article>

            <article class="rounded-2xl overflow-hidden" style="background: rgba(15,23,42,0.03); border: 1px solid rgba(15,23,42,0.108);">
                <div class="aspect-square overflow-hidden">
                    <img src="{{ asset('public/assets/images/team/team-michael-thompson.jpg') }}" alt="Michael Thompson, Sales and Partnerships Manager at LimoSchedule" width="1254" height="1254" class="w-full h-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="p-6">
                    <h2 class="text-slate-900 text-[17px] font-bold mb-1">Michael Thompson</h2>
                    <div class="text-blue-600 text-[12.5px] font-semibold mb-3">Sales &amp; Partnerships Manager</div>
                    <p class="text-slate-600 text-[13.5px] leading-relaxed">Manages sales and partnership relationships for LimoSchedule.</p>
                </div>
            </article>

        </div>

    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     TEAM FAQ
═══════════════════════════════════════════════════════════════ -->
<section class="relative py-16 lg:py-20 overflow-hidden" style="background: #FFFFFF;">
    <div class="relative z-10 max-w-2xl mx-auto px-5 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-black tracking-tight leading-[1.15] mb-6 text-slate-900 text-center">
            Getting in Touch
        </h2>
        <div class="flex flex-col gap-3">
            <div class="rounded-2xl p-5" style="background: rgba(15,23,42,0.041); border: 1px solid rgba(15,23,42,0.095);">
                <h3 class="text-slate-900 font-semibold text-[14.5px] mb-1.5">How can I get in touch with the LimoSchedule team?</h3>
                <p class="text-slate-600 text-[13.5px] leading-relaxed">You can reach the LimoSchedule team by email at support@limoschedule.com, by phone, through the <a href="{{ route('contact') }}" class="text-blue-600 hover:text-blue-700 font-semibold">contact form</a>, or via WhatsApp.</p>
            </div>
            <div class="rounded-2xl p-5" style="background: rgba(15,23,42,0.041); border: 1px solid rgba(15,23,42,0.095);">
                <h3 class="text-slate-900 font-semibold text-[14.5px] mb-1.5">Who do I contact for a demo or general questions?</h3>
                <p class="text-slate-600 text-[13.5px] leading-relaxed">Use the <a href="{{ route('contact') }}" class="text-blue-600 hover:text-blue-700 font-semibold">contact page</a> to request a demo or ask a general question, or explore the <a href="{{ route('demo') }}" class="text-blue-600 hover:text-blue-700 font-semibold">live demo</a> directly to see the platform first.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════
     MORE TO EXPLORE
═══════════════════════════════════════════════════════════════ -->
<section class="relative py-16 overflow-hidden" style="background: #F8FAFC;">
    <div class="relative z-10 max-w-3xl mx-auto px-5 sm:px-6 lg:px-8 text-center">
        <p class="text-slate-500 text-[14px]">
            Learn more <a href="{{ route('about') }}" class="text-blue-600 hover:text-blue-700 font-semibold transition-colors duration-200">about LimoSchedule</a>, or explore the <a href="{{ route('platform') }}" class="text-blue-600 hover:text-blue-700 font-semibold transition-colors duration-200">platform</a>.
        </p>
    </div>
</section>

@include('partials.brand._cta-band')


@endsection
