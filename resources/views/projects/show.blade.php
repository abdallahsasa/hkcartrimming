@extends('layouts.app')

@section('meta_title', ($project->meta_title ?: $project->title . ' | HK Car Trimming'))
@section('meta_description', ($project->meta_description ?: $project->result_summary))
@section('og_image', $project->hasMedia('project_after') ? $project->getFirstMediaUrl('project_after') : asset('images/og-share.jpg'))

@section('schema_markup')
<!-- Breadcrumb Schema Markup for Google SEO -->
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        {
            "@@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "{{ route('home') }}"
        },
        {
            "@@type": "ListItem",
            "position": 2,
            "name": "Projects",
            "item": "{{ route('projects.index') }}"
        },
        {
            "@@type": "ListItem",
            "position": 3,
            "name": "{{ addslashes($project->title) }}",
            "item": "{{ url()->current() }}"
        }
    ]
}
</script>
@endsection

@section('content')
<!-- Header Page Banner -->
<section class="py-12 bg-luxury-card border-b border-luxury-border relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-4">
            <a href="{{ route('projects.index') }}" class="text-gold-500 hover:text-white transition text-xs font-bold uppercase tracking-widest inline-flex items-center">
                <i class="fa-solid fa-arrow-left mr-2 {{ app()->getLocale() === 'ar' ? 'rotate-180' : '' }}"></i> {{ __('All Projects') }}
            </a>
            <span class="text-luxury-muted text-xs uppercase tracking-widest block font-semibold">
                @if(app()->getLocale() === 'ar')
                    دراسة حالة {{ $project->vehicle_brand }} {{ $project->vehicle_model }} ({{ $project->vehicle_year ?? 'N/A' }})
                @else
                    {{ $project->vehicle_brand }} {{ $project->vehicle_model }} ({{ $project->vehicle_year ?? 'N/A' }}) Case Study
                @endif
            </span>
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight leading-tight">
                {{ $project->title }}
            </h1>
        </div>
    </div>
</section>

<!-- Before/After Transformation Slider and Summary Cards -->
<section class="py-20 bg-luxury-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- BEFORE / AFTER COMPARISON SLIDER -->
            <div class="relative w-full max-w-xl mx-auto aspect-[4/3] rounded-lg overflow-hidden border border-luxury-border shadow-2xl select-none" id="before-after-slider">
                <!-- Before image (underneath) -->
                @if($project->hasMedia('project_before'))
                    <img src="{{ $project->getFirstMediaUrl('project_before', 'preview') }}" alt="Original interior state" class="absolute inset-0 w-full h-full object-cover">
                @else
                    <img src="https://placehold.co/800x600/1c1917/b91c1c/png?text=Before+State" alt="Original interior state" class="absolute inset-0 w-full h-full object-cover">
                @endif
                <span class="absolute top-4 left-4 bg-red-600/90 text-white font-bold text-xs uppercase px-2.5 py-1 rounded tracking-widest z-20">{{ __('Before') }}</span>

                <!-- After image (overlay with dynamic width) -->
                <div class="absolute inset-0 w-full h-full overflow-hidden" id="after-img-container" style="width: 50%;">
                    @if($project->hasMedia('project_after'))
                        <img src="{{ $project->getFirstMediaUrl('project_after', 'preview') }}" alt="Completed trim state" class="absolute inset-0 w-full h-full max-w-none object-cover" id="after-img">
                    @else
                        <img src="https://placehold.co/800x600/1c1917/15803d/png?text=After+State" alt="Completed trim state" class="absolute inset-0 w-full h-full max-w-none object-cover" id="after-img">
                    @endif
                    <span class="absolute top-4 right-4 bg-green-600/90 text-white font-bold text-xs uppercase px-2.5 py-1 rounded tracking-widest z-20">{{ __('After') }}</span>
                </div>

                <!-- Slider bar & controller -->
                <div class="absolute inset-y-0 w-1 bg-gold-500 cursor-ew-resize z-30" id="slider-bar" style="left: 50%;">
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-8 h-8 rounded-full gold-gradient border-2 border-white flex items-center justify-center text-luxury-bg shadow-xl">
                        <i class="fa-solid fa-arrows-left-right text-xs"></i>
                    </div>
                </div>

                <!-- Invisible Range Input covering the whole container -->
                <input type="range" min="0" max="100" value="50" class="absolute inset-0 w-full h-full opacity-0 cursor-ew-resize z-40" id="slider-range-input">
            </div>

            <!-- SPECIFICATIONS PANEL -->
            <div class="space-y-6">
                <span class="bg-gold-500/10 border border-gold-500/30 text-gold-500 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">{{ __('Specifications') }}</span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-white">{{ __('Project Blueprint') }}</h2>
                
                <div class="grid grid-cols-2 gap-6 bg-luxury-card border border-luxury-border p-6 rounded-lg shadow-lg text-sm text-gray-300">
                    <div>
                        <span class="text-xs text-luxury-muted block mb-0.5">{{ __('Vehicle Brand') }}</span>
                        <strong class="text-white text-base">{{ $project->vehicle_brand }}</strong>
                    </div>
                    <div>
                        <span class="text-xs text-luxury-muted block mb-0.5">{{ __('Vehicle Model') }}</span>
                        <strong class="text-white text-base">{{ $project->vehicle_model }}</strong>
                    </div>
                    <div>
                        <span class="text-xs text-luxury-muted block mb-0.5">{{ __('Completion Date') }}</span>
                        <strong class="text-white text-base">
                            @if($project->completion_date)
                                @if(app()->getLocale() === 'ar')
                                    {{ $project->completion_date->translatedFormat('F Y') }}
                                @else
                                    {{ $project->completion_date->format('M Y') }}
                                @endif
                            @else
                                {{ __('N/A') }}
                            @endif
                        </strong>
                    </div>
                    <div>
                        <span class="text-xs text-luxury-muted block mb-0.5">{{ __('Service Category') }}</span>
                        <strong class="text-white text-base">{{ $project->service->title ?? __('Custom Upholstery') }}</strong>
                    </div>
                    @if($project->location)
                        <div class="col-span-2">
                            <span class="text-xs text-luxury-muted block mb-0.5">{{ __('Location') }}</span>
                            <strong class="text-white text-base"><i class="fa-solid fa-location-dot text-gold-500 mr-2"></i>{{ $project->location }}</strong>
                        </div>
                    @endif
                </div>

                <!-- Call to action icons -->
                <div class="flex gap-4 pt-2">
                    <a href="tel:{{ str_replace(' ', '', \App\Models\Setting::get('phone', '0426 141 315')) }}" 
                       class="flex-1 gold-gradient text-luxury-bg font-bold py-3.5 px-6 rounded shadow text-center hover:opacity-90 transition">
                        <i class="fa-solid fa-phone mr-2"></i>{{ __('Call Upholsterer') }}
                    </a>
                    <a href="https://wa.me/{{ str_replace(' ', '', \App\Models\Setting::get('whatsapp_number', '0426141315')) }}" 
                       target="_blank"
                       class="flex-1 bg-transparent text-[#25D366] hover:text-white border border-[#25D366] hover:bg-[#25D366] font-bold py-3.5 px-6 rounded text-center transition">
                        <i class="fa-brands fa-whatsapp mr-2"></i>{{ __('WhatsApp Us') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Dynamic Before/After slider javascript -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const slider = document.getElementById('before-after-slider');
                const container = document.getElementById('after-img-container');
                const bar = document.getElementById('slider-bar');
                const input = document.getElementById('slider-range-input');
                const img = document.getElementById('after-img');

                if (slider && container && bar && input) {
                    const resizeAfterImg = () => {
                        if (img) img.style.width = slider.offsetWidth + 'px';
                    };
                    resizeAfterImg();
                    window.addEventListener('resize', resizeAfterImg);

                    input.addEventListener('input', (e) => {
                        const val = e.target.value;
                        container.style.width = val + '%';
                        bar.style.left = val + '%';
                    });
                }
            });
        </script>

        <!-- STUDY DETAILS -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 pt-8 border-t border-luxury-border">
            
            <!-- Side details (problem and materials) -->
            <div class="lg:col-span-1 space-y-8">
                @if($project->problem_description)
                    <div class="space-y-3">
                        <h3 class="text-xl font-serif font-bold text-white flex items-center">
                            <i class="fa-solid fa-circle-exclamation text-red-500 mr-2.5"></i>{{ __('The Problem') }}
                        </h3>
                        <p class="text-sm text-luxury-muted leading-relaxed">
                            {{ $project->problem_description }}
                        </p>
                    </div>
                @endif

                @if($project->materials_used)
                    <div class="space-y-3">
                        <h3 class="text-xl font-serif font-bold text-white flex items-center">
                            <i class="fa-solid fa-gem text-gold-500 mr-2.5"></i>{{ __('Materials Used') }}
                        </h3>
                        <p class="text-sm text-luxury-muted leading-relaxed">
                            {{ $project->materials_used }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Detailed work completed (Rich Text) -->
            <div class="lg:col-span-2 space-y-6">
                <div class="space-y-3">
                    <h3 class="text-xl font-serif font-bold text-white flex items-center">
                        <i class="fa-solid fa-circle-check text-green-500 mr-2.5"></i>{{ __('Work Completed') }}
                    </h3>
                    <div class="prose prose-invert prose-gold leading-relaxed text-gray-300 text-sm">
                        {!! \App\Support\HtmlSanitizer::sanitize($project->work_completed) !!}
                    </div>
                </div>

                @if($project->result_summary)
                    <div class="p-6 bg-luxury-card border border-luxury-border rounded-lg space-y-3 mt-8">
                        <h4 class="text-white font-serif font-semibold text-lg">{{ __('Final Outcome') }}</h4>
                        <p class="text-sm text-luxury-muted leading-relaxed">
                            {{ $project->result_summary }}
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- EXTRA GALLERY -->
        @if($project->hasMedia('project_gallery') && $project->getMedia('project_gallery')->count() > 0)
            <div class="space-y-6 pt-12 border-t border-luxury-border">
                <h3 class="text-2xl font-serif font-bold text-white text-center">{{ __('Project Gallery') }}</h3>
                <p class="text-center text-xs text-luxury-muted max-w-sm mx-auto">{{ __('Explore high-resolution angles of the final completed trimming work.') }}</p>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($project->getMedia('project_gallery') as $media)
                        <div class="bg-luxury-card border border-luxury-border rounded-lg overflow-hidden aspect-square shadow hover:border-gold-500 transition duration-300">
                            <img src="{{ $media->getUrl('preview') }}" alt="Interior trim detailed angle" class="w-full h-full object-cover" loading="lazy">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<!-- RELATED PROJECTS / RECOMMENDATIONS -->
@if($relatedProjects->count() > 0)
<section class="py-24 bg-luxury-card border-t border-luxury-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">{{ __('Recommended Work') }}</span>
            <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white mt-1">{{ __('Other Dynamic Transformations') }}</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($relatedProjects as $relProj)
                <div class="bg-luxury-bg border border-luxury-border rounded-lg overflow-hidden hover:border-gold-500 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                    <div>
                        <!-- After image -->
                        <div class="h-56 bg-gray-900 overflow-hidden relative">
                            @if($relProj->hasMedia('project_after'))
                                <img src="{{ $relProj->getFirstMediaUrl('project_after', 'preview') }}" 
                                     alt="{{ $relProj->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                     loading="lazy">
                            @else
                                <img src="https://placehold.co/800x600/1c1917/d4af37/png?text={{ urlencode($relProj->title) }}" 
                                     alt="{{ $relProj->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                     loading="lazy">
                            @endif
                        </div>

                        <!-- Info -->
                        <div class="p-6 space-y-2">
                            <span class="text-xs font-bold uppercase text-luxury-muted block">
                                {{ $relProj->vehicle_brand }} {{ $relProj->vehicle_model }} ({{ $relProj->vehicle_year ?? 'N/A' }})
                            </span>
                            <h3 class="text-lg font-serif font-bold text-white group-hover:text-gold-500 transition duration-300">
                                {{ $relProj->title }}
                            </h3>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <a href="{{ route('projects.show', $relProj->slug) }}" 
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
@endsection
