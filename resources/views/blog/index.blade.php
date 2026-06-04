@extends('layouts.app')

@section('meta_title', app()->getLocale() === 'ar' ? 'المدونة وحقائب المعرفة | إتش كيه لتنجيد السيارات' : 'Expert Auto Upholstery Blog & News | HK Car Trimming')
@section('meta_description', app()->getLocale() === 'ar' ? 'اقرأ أحدث المقالات والنصائح الاحترافية حول تنجيد السيارات وترميم الجلد وإصلاح الأسقف في فيكتوريا.' : 'Read our latest articles, expert guides, and tips on automotive upholstery, leather restoration, steering wheel wraps, and roof lining repair.')

@section('content')
<!-- Header Page Banner -->
<section class="py-16 bg-luxury-card border-b border-luxury-border relative text-center">
    <div class="absolute inset-0 bg-gradient-to-r from-gold-500/5 via-transparent to-gold-500/5 pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">{{ app()->getLocale() === 'ar' ? 'المعرفة الحرفية' : 'Craftsmanship Insights' }}</span>
        <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight">
            {{ app()->getLocale() === 'ar' ? 'المدونة وأخبار التنجيد' : 'Our Blog & News' }}
        </h1>
        <p class="text-luxury-muted text-sm sm:text-base max-w-xl mx-auto">
            {{ app()->getLocale() === 'ar' ? 'دليلك الحرفي للعناية بمقصورة سيارتك، والتعرف على أحدث تصاميم ومواد التنجيد الفاخرة.' : 'Your ultimate guide to vehicle interior care, custom styling, material selection, and trimming restoration.' }}
        </p>
    </div>
</section>

<!-- Blog Filter/Search & Grid -->
<section class="py-20 bg-luxury-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- Search bar -->
        <div class="max-w-md mx-auto">
            <form action="{{ route('blog.index') }}" method="GET" class="relative">
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن مقال...' : 'Search articles...' }}"
                       class="w-full bg-luxury-card border border-luxury-border focus:border-gold-500 rounded-full py-3 px-6 pr-12 text-sm text-white focus:outline-none transition placeholder-luxury-muted/70">
                <button type="submit" class="absolute top-1/2 -translate-y-1/2 right-4 text-gold-500 hover:text-white transition">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
        </div>

        <!-- Blog Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($posts as $post)
                <div class="bg-luxury-card border border-luxury-border rounded-lg overflow-hidden hover:border-gold-500 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                    <div>
                        <!-- Cover Image -->
                        <div class="h-56 bg-gray-900 overflow-hidden relative">
                            @if($post->hasMedia('post_featured'))
                                <img src="{{ $post->getFirstMediaUrl('post_featured', 'preview') }}" 
                                     alt="{{ $post->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                     loading="lazy">
                            @else
                                <img src="https://placehold.co/800x600/1c1917/d4af37/png?text={{ urlencode($post->title) }}" 
                                     alt="{{ $post->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                     loading="lazy">
                            @endif
                            
                            <!-- Date Badge -->
                            <span class="absolute bottom-4 left-4 bg-luxury-bg/90 backdrop-blur-sm text-gold-500 font-semibold text-[10px] uppercase tracking-wider px-2.5 py-1 rounded border border-luxury-border">
                                <i class="fa-regular fa-calendar mr-1.5"></i>{{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
                            </span>
                        </div>

                        <!-- Content -->
                        <div class="p-6 space-y-3">
                            <div class="flex items-center text-xs text-luxury-muted space-x-4">
                                <span class="flex items-center">
                                    <i class="fa-regular fa-eye mr-1.5 text-gold-500"></i>{{ $post->view_count }} {{ app()->getLocale() === 'ar' ? 'مشاهدة' : 'views' }}
                                </span>
                            </div>
                            
                            <h3 class="text-xl font-serif font-bold text-white group-hover:text-gold-500 transition duration-300 leading-snug">
                                {{ $post->title }}
                            </h3>
                            
                            <p class="text-sm text-luxury-muted leading-relaxed line-clamp-3">
                                {{ $post->excerpt }}
                            </p>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <a href="{{ route('blog.show', $post->slug) }}" 
                           class="inline-flex items-center text-sm font-semibold text-gold-500 hover:text-white transition duration-300">
                            {{ app()->getLocale() === 'ar' ? 'اقرأ المقال بالكامل' : 'Read Full Article' }} 
                            <i class="fa-solid fa-arrow-right ml-2 text-xs {{ app()->getLocale() === 'ar' ? 'rotate-180' : '' }}"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-20 text-luxury-muted font-serif">
                    {{ app()->getLocale() === 'ar' ? 'لم يتم العثور على أي مقالات.' : 'No blog posts found.' }}
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="pt-8">
            {{ $posts->links() }}
        </div>
    </div>
</section>
@endsection
