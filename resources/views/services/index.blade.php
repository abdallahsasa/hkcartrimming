@extends('layouts.app')

@section('meta_title', app()->getLocale() === 'ar' ? 'خدمات تنجيد وترميم السيارات | HK Car Trimming' : 'Expert Car Upholstery & Restoration Services | HK Car Trimming')
@section('meta_description', app()->getLocale() === 'ar' ? 'تصفح مجموعتنا الواسعة من خدمات تنجيد السيارات المخصصة في فيكتوريا، بما في ذلك إصلاح المقاعد، وتغليف المقاود، واستبدال بطانات الأسقف، وترميم الجلود.' : 'Browse our wide range of custom auto upholstery services in Victoria, including car seat repair, steering wheel wrapping, roof lining replacement, leather restoration, and custom floor mats.')

@section('content')
<!-- Header Page Banner -->
<section class="py-16 bg-luxury-card border-b border-luxury-border relative text-center">
    <div class="absolute inset-0 bg-gradient-to-r from-gold-500/5 via-transparent to-gold-500/5 pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">{{ app()->getLocale() === 'ar' ? 'إتقان وجودة العمل' : 'Premium Workmanship' }}</span>
        <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight">{{ app()->getLocale() === 'ar' ? 'خدمات التنجيد لدينا' : 'Our Upholstery Services' }}</h1>
        <p class="text-luxury-muted text-sm sm:text-base max-w-xl mx-auto">
            {{ app()->getLocale() === 'ar' ? 'من ترميم مقصورات السيارات الكلاسيكية إلى أغطية مقود السيارة الفاخرة المخصصة وإصلاح بطانات السقف المتنقلة.' : 'From classic car interior restorations to high-end custom steering wheel wraps and mobile roof lining repairs.' }}
        </p>
    </div>
</section>

<!-- Services Grid -->
<section class="py-24 bg-luxury-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($services as $service)
                <div class="bg-luxury-card border border-luxury-border rounded-lg overflow-hidden hover:border-gold-500 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                    <div>
                        <!-- Image -->
                        <div class="h-60 bg-gray-900 overflow-hidden relative">
                            @if($service->hasMedia('service_featured'))
                                <img src="{{ $service->getFirstMediaUrl('service_featured', 'preview') }}" 
                                     alt="{{ $service->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                                     loading="lazy">
                            @else
                                <img src="https://placehold.co/800x600/1c1917/d4af37/png?text={{ urlencode($service->title) }}" 
                                     alt="{{ $service->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                                     loading="lazy">
                            @endif
                        </div>
                        
                        <!-- Content -->
                        <div class="p-8 space-y-4">
                            <h3 class="text-2xl font-serif font-bold text-white group-hover:text-gold-500 transition duration-300">
                                {{ $service->title }}
                            </h3>
                            <p class="text-sm text-luxury-muted leading-relaxed">
                                {{ $service->short_description }}
                            </p>
                        </div>
                    </div>

                    <div class="p-8 pt-0">
                        <a href="{{ route('services.show', $service->slug) }}" 
                           class="inline-flex items-center text-sm font-semibold text-gold-500 hover:text-white transition duration-300">
                            {{ __('Explore Service Details') }} <i class="fa-solid fa-arrow-right ml-2 text-xs {{ app()->getLocale() === 'ar' ? 'rotate-180' : '' }}"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-16 text-luxury-muted font-serif">
                    {{ app()->getLocale() === 'ar' ? 'لم يتم العثور على خدمات.' : 'No services found.' }}
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-16 bg-luxury-card border-t border-b border-luxury-border text-center">
    <div class="max-w-4xl mx-auto px-4 space-y-6">
        <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white">{{ app()->getLocale() === 'ar' ? 'ألم تجد ما تبحث عنه؟' : "Don't See What You're Looking For?" }}</h2>
        <p class="text-luxury-muted text-sm sm:text-base max-w-xl mx-auto">
            {{ app()->getLocale() === 'ar' ? 'نتعامل مع مجموعة واسعة من مشاريع تنجيد السيارات المخصصة. اتصل بنا مباشرة لمناقشة احتياجاتك المحددة والحصول على عرض أسعار مجاني.' : "We handle a wide range of custom auto upholstery projects. Contact us directly to discuss your specific needs and receive a free quote." }}
        </p>
        <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-2">
            <a href="tel:{{ str_replace(' ', '', \App\Models\Setting::get('phone', '0426 141 315')) }}" 
               class="w-full sm:w-auto gold-gradient text-luxury-bg font-bold py-3.5 px-8 rounded border border-gold-500 shadow-lg text-center hover:opacity-90 transform transition hover:scale-105 duration-300">
                <i class="fa-solid fa-phone mr-2"></i>{{ __('Call') }}: {{ \App\Models\Setting::get('phone', '0426 141 315') }}
            </a>
            <a href="{{ route('contact') }}" 
               class="w-full sm:w-auto bg-transparent text-white border border-gray-600 hover:border-gold-500 hover:text-gold-500 font-bold py-3.5 px-8 rounded text-center transition duration-300">
                {{ app()->getLocale() === 'ar' ? 'أرسل رسالة' : 'Send Message' }}
            </a>
        </div>
    </div>
</section>
@endsection
