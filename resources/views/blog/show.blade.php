@extends('layouts.app')

@section('meta_title', ($post->meta_title ?: $post->title . ' | HK Car Trimming Blog'))
@section('meta_description', ($post->meta_description ?: $post->excerpt))
@section('og_image', $post->hasMedia('post_featured') ? $post->getFirstMediaUrl('post_featured') : asset('images/og-share.jpg'))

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
            "name": "Blog",
            "item": "{{ route('blog.index') }}"
        },
        {
            "@@type": "ListItem",
            "position": 3,
            "name": "{{ addslashes($post->title) }}",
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
            <a href="{{ route('blog.index') }}" class="text-gold-500 hover:text-white transition text-xs font-bold uppercase tracking-widest inline-flex items-center">
                <i class="fa-solid fa-arrow-left mr-2 {{ app()->getLocale() === 'ar' ? 'rotate-180' : '' }}"></i> 
                {{ app()->getLocale() === 'ar' ? 'العودة للمدونة' : 'Back to Blog' }}
            </a>
            
            <div class="flex items-center space-x-4 text-xs text-luxury-muted">
                <span class="bg-gold-500/10 border border-gold-500/30 text-gold-500 px-3 py-1 rounded-full uppercase tracking-wider font-semibold">
                    {{ app()->getLocale() === 'ar' ? 'مقال المدونة' : 'Blog Article' }}
                </span>
                <span>•</span>
                <span class="flex items-center">
                    <i class="fa-regular fa-calendar mr-1.5 text-gold-500"></i>{{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
                </span>
                <span>•</span>
                <span class="flex items-center">
                    <i class="fa-regular fa-eye mr-1.5 text-gold-500"></i>{{ $post->view_count }} {{ app()->getLocale() === 'ar' ? 'مشاهدة' : 'views' }}
                </span>
            </div>
            
            <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight leading-tight max-w-4xl">
                {{ $post->title }}
            </h1>
        </div>
    </div>
</section>

<!-- Article Main Area -->
<section class="py-20 bg-luxury-bg">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- Large Featured Image -->
        <div class="w-full aspect-[21/9] bg-gray-900 border border-luxury-border rounded-lg overflow-hidden shadow-2xl relative">
            @if($post->hasMedia('post_featured'))
                <img src="{{ $post->getFirstMediaUrl('post_featured', 'preview') }}" 
                     alt="{{ $post->title }}" 
                     class="w-full h-full object-cover">
            @else
                <img src="https://placehold.co/1200x500/1c1917/d4af37/png?text={{ urlencode($post->title) }}" 
                     alt="{{ $post->title }}" 
                     class="w-full h-full object-cover">
            @endif
        </div>

        <!-- Excerpt Callout -->
        @if($post->excerpt)
            <div class="p-6 bg-luxury-card border-l-4 border-gold-500 rounded-r-lg text-gray-300 italic text-base leading-relaxed">
                "{{ $post->excerpt }}"
            </div>
        @endif

        <!-- Body Content -->
        <article class="prose prose-invert max-w-none prose-gold leading-relaxed text-gray-300 text-sm sm:text-base border-b border-luxury-border/60 pb-12">
            {!! \App\Support\HtmlSanitizer::sanitize($post->content) !!}
        </article>

        <!-- Share Article -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 py-4">
            <span class="text-white font-serif font-semibold text-lg">
                {{ app()->getLocale() === 'ar' ? 'مشاركة هذا المقال:' : 'Share this article:' }}
            </span>
            <div class="flex items-center gap-3">
                <!-- Facebook -->
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                   target="_blank"
                   class="w-10 h-10 rounded-full bg-luxury-card border border-luxury-border hover:border-blue-600 hover:text-blue-600 text-gray-300 flex items-center justify-center transition shadow-lg">
                    <i class="fa-brands fa-facebook-f text-sm"></i>
                </a>
                <!-- Twitter -->
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" 
                   target="_blank"
                   class="w-10 h-10 rounded-full bg-luxury-card border border-luxury-border hover:border-sky-400 hover:text-sky-400 text-gray-300 flex items-center justify-center transition shadow-lg">
                    <i class="fa-brands fa-twitter text-sm"></i>
                </a>
                <!-- WhatsApp -->
                <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' ' . url()->current()) }}" 
                   target="_blank"
                   class="w-10 h-10 rounded-full bg-luxury-card border border-luxury-border hover:border-[#25D366] hover:text-[#25D366] text-gray-300 flex items-center justify-center transition shadow-lg">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                </a>
            </div>
        </div>

    </div>
</section>

<!-- RELATED POSTS -->
@if($relatedPosts->count() > 0)
<section class="py-20 bg-luxury-card border-t border-luxury-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">{{ app()->getLocale() === 'ar' ? 'قراءات موصى بها' : 'Recommended Reading' }}</span>
            <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white mt-1">
                {{ app()->getLocale() === 'ar' ? 'مقالات أخرى قد تهمك' : 'Other Insights From Our Blog' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($relatedPosts as $relPost)
                <div class="bg-luxury-bg border border-luxury-border rounded-lg overflow-hidden hover:border-gold-500 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                    <div>
                        <!-- Cover image -->
                        <div class="h-56 bg-gray-900 overflow-hidden relative">
                            @if($relPost->hasMedia('post_featured'))
                                <img src="{{ $relPost->getFirstMediaUrl('post_featured', 'preview') }}" 
                                     alt="{{ $relPost->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                     loading="lazy">
                            @else
                                <img src="https://placehold.co/800x600/1c1917/d4af37/png?text={{ urlencode($relPost->title) }}" 
                                     alt="{{ $relPost->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                     loading="lazy">
                            @endif
                        </div>

                        <!-- Info -->
                        <div class="p-6 space-y-2">
                            <span class="text-xs text-luxury-muted block">
                                {{ $relPost->published_at ? $relPost->published_at->format('M d, Y') : $relPost->created_at->format('M d, Y') }}
                            </span>
                            <h3 class="text-lg font-serif font-bold text-white group-hover:text-gold-500 transition duration-300 line-clamp-2 leading-snug">
                                {{ $relPost->title }}
                            </h3>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <a href="{{ route('blog.show', $relPost->slug) }}" 
                           class="inline-flex items-center text-sm font-semibold text-gold-500 hover:text-white transition duration-300">
                            {{ app()->getLocale() === 'ar' ? 'اقرأ المقال' : 'Read Article' }} 
                            <i class="fa-solid fa-arrow-right ml-2 text-xs {{ app()->getLocale() === 'ar' ? 'rotate-180' : '' }}"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
