@extends('layouts.app')

@section('meta_title', app()->getLocale() === 'ar' ? 'مشاريع العملاء ودراسات الحالة | HK Car Trimming' : 'Customer Projects & Trim Case Studies | HK Car Trimming')
@section('meta_description', app()->getLocale() === 'ar' ? 'استكشف محفظة أعمالنا لتنجيد مقصورات السيارات الفاخرة، وتغليف المقود، واستبدال بطانة السقف، وترميم المقاعد الجلدية في فيكتوريا، أستراليا.' : 'Explore our portfolio of premium car interior trimming, steering wheel wrapping, roof lining replacement, and leather upholstery restoration across Victoria, Australia.')

@section('content')
<!-- Header Page Banner -->
<section class="py-16 bg-luxury-card border-b border-luxury-border relative text-center">
    <div class="absolute inset-0 bg-gradient-to-r from-gold-500/5 via-transparent to-gold-500/5 pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">{{ app()->getLocale() === 'ar' ? 'معرض أعمالنا' : 'Our Portfolio' }}</span>
        <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight">{{ app()->getLocale() === 'ar' ? 'مشاريع العملاء' : 'Customer Projects' }}</h1>
        <p class="text-luxury-muted text-sm sm:text-base max-w-xl mx-auto">
            {{ app()->getLocale() === 'ar' ? 'تحولات حقيقية للمركبات الكلاسيكية والرياضية والفاخرة. صُنعت بدقة متناهية.' : 'Real transformations of classic, sports, and luxury vehicles. Crafted with absolute precision.' }}
        </p>
    </div>
</section>

<!-- Filter Navigation and Grid -->
<section class="py-24 bg-luxury-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Filter Tabs -->
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('projects.index') }}" 
               class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider border {{ !request('service') ? 'gold-gradient text-luxury-bg border-gold-500' : 'bg-luxury-card text-gray-300 border-luxury-border hover:border-gold-500 transition' }}">
                {{ __('All Projects') }}
            </a>
            @foreach($services as $serv)
                <a href="{{ route('projects.index', ['service' => $serv->slug]) }}" 
                   class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider border {{ request('service') === $serv->slug ? 'gold-gradient text-luxury-bg border-gold-500' : 'bg-luxury-card text-gray-300 border-luxury-border hover:border-gold-500 transition' }}">
                    {{ $serv->title }}
                </a>
            @endforeach
        </div>

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($projects as $project)
                <div class="bg-luxury-card border border-luxury-border rounded-lg overflow-hidden hover:border-gold-500 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                    <div>
                        <!-- After Image -->
                        <div class="h-60 bg-gray-900 overflow-hidden relative">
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
                            <span class="absolute bottom-4 left-4 bg-luxury-bg/90 backdrop-blur-sm text-gold-500 font-semibold text-xs px-3 py-1 rounded border border-luxury-border">
                                {{ $project->service->title ?? __('Custom Upholstery') }}
                            </span>
                        </div>

                        <!-- Content -->
                        <div class="p-6 space-y-3">
                            <span class="text-xs font-bold uppercase text-luxury-muted block">
                                {{ $project->vehicle_brand }} {{ $project->vehicle_model }} ({{ $project->vehicle_year ?? __('N/A') }})
                            </span>
                            <h3 class="text-xl font-serif font-bold text-white group-hover:text-gold-500 transition duration-300">
                                {{ $project->title }}
                            </h3>
                            <p class="text-xs text-luxury-muted flex items-center">
                                <i class="fa-solid fa-location-dot mr-1.5 text-gold-500"></i>{{ $project->location ?? 'Victoria, Australia' }}
                            </p>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <a href="{{ route('projects.show', $project->slug) }}" 
                           class="inline-flex items-center text-sm font-semibold text-gold-500 hover:text-white transition duration-300">
                            {{ __('View Case Study') }} <i class="fa-solid fa-arrow-right ml-2 text-xs {{ app()->getLocale() === 'ar' ? 'rotate-180' : '' }}"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-20 text-luxury-muted font-serif">
                    {{ app()->getLocale() === 'ar' ? 'لم يتم العثور على مشاريع مخصصة في هذه الفئة.' : 'No custom projects found in this category.' }}
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="pt-8">
            {{ $projects->links() }}
        </div>
    </div>
</section>
@endsection
