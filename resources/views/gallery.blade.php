@extends('layouts.app')

@section('meta_title', app()->getLocale() === 'ar' ? 'معرض مقصورات السيارات | HK Car Trimming' : 'Vehicle Interior Gallery | HK Car Trimming')
@section('meta_description', app()->getLocale() === 'ar' ? 'شاهد معرضنا لمقاعد السيارات الجلدية وتنجيد بطانات السقف وخياطة مقود السيارة المخصص وألواح الأبواب ومشاريع الترميم المكتملة في فيكتوريا، أستراليا.' : 'View our gallery of leather car seats, roof linings, custom steering wheel stitching, door panels, and restoration projects completed in Victoria, Australia.')

@section('content')
<!-- Header Page Banner -->
<section class="py-16 bg-luxury-card border-b border-luxury-border relative text-center">
    <div class="absolute inset-0 bg-gradient-to-r from-gold-500/5 via-transparent to-gold-500/5 pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">{{ __('Digital Showroom') }}</span>
        <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight">{{ __('Our Work Gallery') }}</h1>
        <p class="text-luxury-muted text-sm sm:text-base max-w-xl mx-auto">
            {{ __('Browse high-resolution photographs of our custom auto upholstery and interior trim craftsmanship.') }}
        </p>
    </div>
</section>

<!-- Filter Navigation and Grid -->
<section class="py-24 bg-luxury-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Filter Tabs -->
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('gallery') }}" 
               class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider border {{ !request('service') ? 'gold-gradient text-luxury-bg border-gold-500' : 'bg-luxury-card text-gray-300 border-luxury-border hover:border-gold-500 transition' }}">
                {{ __('All Photos') }}
            </a>
            @foreach($services as $serv)
                <a href="{{ route('gallery', ['service' => $serv->slug]) }}" 
                   class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider border {{ request('service') === $serv->slug ? 'gold-gradient text-luxury-bg border-gold-500' : 'bg-luxury-card text-gray-300 border-luxury-border hover:border-gold-500 transition' }}">
                    {{ $serv->title }}
                </a>
            @endforeach
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse($galleryImages as $item)
                <div class="bg-luxury-card border border-luxury-border rounded-lg overflow-hidden group hover:border-gold-500 transition duration-300 relative aspect-square shadow">
                    @if($item->hasMedia('gallery'))
                        <img src="{{ $item->getFirstMediaUrl('gallery', 'preview') }}" 
                             alt="{{ $item->alt_text ?: $item->title ?: __('Custom Upholstery') }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                             loading="lazy">
                    @else
                        <img src="https://placehold.co/600x600/1c1917/d4af37/png?text={{ urlencode($item->title ?: __('Custom Upholstery')) }}" 
                             alt="{{ $item->alt_text ?: $item->title ?: __('Custom Upholstery') }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                             loading="lazy">
                    @endif
                    
                    <!-- Overlay link to Project or Service details -->
                    <div class="absolute inset-0 bg-black/75 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center p-4">
                        <div class="text-center space-y-3">
                            <h3 class="text-white font-serif font-semibold text-base leading-tight">
                                {{ $item->title ?: __('Custom Upholstery') }}
                            </h3>
                            @if($item->service)
                                <span class="block text-[10px] text-gold-500 uppercase tracking-widest font-semibold">
                                    {{ $item->service->title }}
                                </span>
                            @endif
                            <div class="pt-1.5">
                                @if($item->project)
                                    <a href="{{ route('projects.show', $item->project->slug) }}" 
                                       class="inline-block text-xs bg-gold-500 text-luxury-bg font-bold px-3 py-1.5 rounded transition hover:bg-white shadow">
                                        {{ __('View Case Study') }}
                                    </a>
                                @elseif($item->service)
                                    <a href="{{ route('services.show', $item->service->slug) }}" 
                                       class="inline-block text-xs bg-gold-500 text-luxury-bg font-bold px-3 py-1.5 rounded transition hover:bg-white shadow">
                                        {{ app()->getLocale() === 'ar' ? 'معلومات الخدمة' : 'Service Info' }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-20 text-luxury-muted font-serif">
                    {{ app()->getLocale() === 'ar' ? 'لم يتم العثور على صور في المعرض.' : 'No images found in the gallery.' }}
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
