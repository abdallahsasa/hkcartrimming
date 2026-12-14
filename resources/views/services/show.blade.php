@extends('layouts.app')

@section('meta_title', ($service->meta_title ?: $service->title . ' | HK Car Trimming'))
@section('meta_description', ($service->meta_description ?: $service->short_description))
@section('og_image', $service->hasMedia('service_featured') ? $service->getFirstMediaUrl('service_featured') : asset('images/og-share.jpg'))

@section('schema_markup')
<!-- FAQ Schema Markup for Rich Snippets -->
@if($service->faqs->count() > 0)
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "FAQPage",
    "mainEntity": [
        @foreach($service->faqs as $faq)
        {
            "@@type": "Question",
            "name": "{{ addslashes($faq->question) }}",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "{{ addslashes(strip_tags($faq->answer)) }}"
            }
        }{{ !$loop->last ? ',' : '' }}
        @endforeach
    ]
}
</script>
@endif

<!-- Service Schema Markup -->
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "{{ addslashes($service->title) }}",
    "provider": {
        "@@type": "AutoBodyShop",
        "name": "{{ \App\Models\Setting::get('business_name', 'HK Car Trimming') }}"
    },
    "description": "{{ addslashes($service->short_description) }}",
    "areaServed": {
        "@@type": "AdministrativeArea",
        "name": "Victoria, Australia"
    }
}
</script>
@endsection

@section('content')
<!-- Detail Banner -->
<section class="py-20 bg-luxury-card border-b border-luxury-border relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-4">
                <a href="{{ route('services.index') }}" class="text-gold-500 hover:text-white transition text-xs font-bold uppercase tracking-widest inline-flex items-center">
                    <i class="fa-solid fa-arrow-left mr-2 {{ app()->getLocale() === 'ar' ? 'rotate-180' : '' }}"></i> {{ __('All Services') }}
                </a>
                <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight leading-tight">
                    {{ $service->title }}
                </h1>
                <p class="text-luxury-muted text-sm sm:text-base leading-relaxed">
                    {{ $service->short_description }}
                </p>
            </div>
            
            <div class="w-full h-80 bg-gray-900 border border-luxury-border rounded-lg overflow-hidden shadow-2xl relative">
                @if($service->hasMedia('service_featured'))
                    <img src="{{ $service->getFirstMediaUrl('service_featured', 'preview') }}" 
                         alt="{{ $service->title }}" 
                         class="w-full h-full object-cover">
                @else
                    <img src="https://placehold.co/800x600/1c1917/d4af37/png?text={{ urlencode($service->title) }}" 
                         alt="{{ $service->title }}" 
                         class="w-full h-full object-cover">
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Description & Details -->
<section class="py-20 bg-luxury-bg">
    <div class="max-w-4xl mx-auto px-4">
        <div class="prose prose-invert max-w-none prose-gold leading-relaxed text-gray-300">
            {!! \App\Support\HtmlSanitizer::sanitize($service->description) !!}
        </div>
    </div>
</section>

<!-- Related Projects / Case Studies -->
@if($service->projects->count() > 0)
<section class="py-20 bg-luxury-card border-t border-b border-luxury-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">{{ __('Our Work') }}</span>
            <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white mt-1">
                @if(app()->getLocale() === 'ar')
                    مشاريع {{ $service->title }} ذات صلة
                @else
                    Related {{ $service->title }} Projects
                @endif
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($service->projects as $project)
                <div class="bg-luxury-bg border border-luxury-border rounded-lg overflow-hidden hover:border-gold-500 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                    <div>
                        <!-- Main after image -->
                        <div class="h-56 bg-gray-900 overflow-hidden relative">
                            @if($project->hasMedia('project_after'))
                                <img src="{{ $project->getFirstMediaUrl('project_after', 'preview') }}" 
                                     alt="{{ $project->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                     loading="lazy">
                            @else
                                <img src="https://placehold.co/800x600/1c1917/d4af37/png?text={{ urlencode($project->title) }}" 
                                     alt="{{ $project->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                     loading="lazy">
                            @endif
                        </div>

                        <!-- Info -->
                        <div class="p-6 space-y-2">
                            <span class="text-xs font-bold uppercase text-luxury-muted block">
                                {{ $project->vehicle_brand }} {{ $project->vehicle_model }} ({{ $project->vehicle_year ?? 'N/A' }})
                            </span>
                            <h3 class="text-lg font-serif font-bold text-white group-hover:text-gold-500 transition duration-300">
                                {{ $project->title }}
                            </h3>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <a href="{{ route('projects.show', $project->slug) }}" 
                           class="inline-flex items-center text-sm font-semibold text-gold-500 hover:text-white transition duration-300">
                            {{ __('View Case Study') }} <i class="fa-solid fa-arrow-right ml-2 text-xs {{ app()->getLocale() === 'ar' ? 'rotate-180' : '' }}"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- FAQs Section -->
@if($service->faqs->count() > 0)
<section class="py-20 bg-luxury-bg">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-12">
            <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">{{ __('Questions & Answers') }}</span>
            <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white mt-1">{{ __('Frequently Asked Questions') }}</h2>
        </div>

        <div class="space-y-4">
            @foreach($service->faqs as $faq)
                <div class="bg-luxury-card border border-luxury-border rounded-lg overflow-hidden transition duration-300" id="faq-item-{{ $faq->id }}">
                    <button class="w-full flex items-center justify-between p-6 text-left focus:outline-none" onclick="toggleFaq({{ $faq->id }})">
                        <span class="font-serif font-semibold text-white pr-4 sm:text-lg">{{ $faq->question }}</span>
                        <i class="fa-solid fa-chevron-down text-gold-500 transition duration-300" id="faq-icon-{{ $faq->id }}"></i>
                    </button>
                    <div class="px-6 pb-6 hidden text-sm text-luxury-muted leading-relaxed border-t border-luxury-border/30 pt-4" id="faq-answer-{{ $faq->id }}">
                        {!! nl2br(e($faq->answer)) !!}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Accordion JS script -->
<script>
    function toggleFaq(id) {
        const answer = document.getElementById('faq-answer-' + id);
        const icon = document.getElementById('faq-icon-' + id);
        const item = document.getElementById('faq-item-' + id);
        
        if (answer && icon) {
            answer.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
            item.classList.toggle('border-gold-500');
        }
    }
</script>
@endif

<!-- Booking CTA Form Card -->
<section class="py-16 bg-luxury-card border-t border-luxury-border relative text-center">
    <div class="max-w-3xl mx-auto px-4 space-y-6">
        <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white">{{ __('Ready to Restore Your Interior?') }}</h2>
        <p class="text-luxury-muted text-sm sm:text-base">
            @if(app()->getLocale() === 'ar')
                احصل على عرض أسعار مخصص لـ {{ strtolower($service->title) }} من إتش كيه لتنجيد السيارات. أكمل النموذج السريع على صفحة الاتصال بنا أو تحدث مباشرة مع فريقنا.
            @else
                Get a tailored quote for {{ strtolower($service->title) }} from HK Car Trimming. Complete the quick form on our contact page or speak directly with our team.
            @endif
        </p>
        <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-2">
            <a href="tel:{{ str_replace(' ', '', \App\Models\Setting::get('phone', '0426 141 315')) }}" 
               class="w-full sm:w-auto gold-gradient text-luxury-bg font-bold py-3.5 px-8 rounded border border-gold-500 shadow-lg text-center hover:opacity-90 transition duration-300">
                <i class="fa-solid fa-phone mr-2"></i>{{ __('Call Now') }}
            </a>
            <a href="{{ route('contact', ['ref' => $service->slug]) }}" 
               class="w-full sm:w-auto bg-transparent text-white border border-gray-600 hover:border-gold-500 hover:text-gold-500 font-bold py-3.5 px-8 rounded text-center transition duration-300">
                {{ __('Inquire Online') }}
            </a>
        </div>
    </div>
</section>
@endsection
