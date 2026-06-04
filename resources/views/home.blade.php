@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center justify-center bg-cover bg-center py-24" style="background-image: linear-gradient(rgba(11, 12, 16, 0.75), rgba(11, 12, 16, 0.85)), url('{{ asset('images/hero-banner.png') }}');">
    <div class="absolute inset-0 bg-gradient-to-t from-luxury-bg via-transparent to-transparent"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-8">
        <span class="text-gold-500 font-semibold tracking-[0.3em] uppercase text-xs sm:text-sm animate-pulse gold-glow">Victoria's Premier Auto Upholsterers</span>
        <h1 class="text-4xl sm:text-6xl lg:text-7xl font-serif font-bold text-white tracking-tight leading-tight max-w-4xl mx-auto">
            Premium Car Upholstery & <span class="gold-text-gradient">Custom Trimming</span>
        </h1>
        <p class="text-gray-300 text-base sm:text-lg lg:text-xl max-w-2xl mx-auto leading-relaxed">
            Transforming vehicle interiors with premium materials, luxury stitching, and expert craftsmanship. Custom leather trim, steering wheels, and roof lining.
        </p>
        <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-4">
            <a href="tel:{{ str_replace(' ', '', \App\Models\Setting::get('phone', '0426 141 315')) }}" 
               class="w-full sm:w-auto gold-gradient text-luxury-bg font-bold py-3.5 px-8 rounded border border-gold-500 shadow-lg text-center hover:opacity-90 hover:scale-105 transform transition duration-300">
                <i class="fa-solid fa-phone mr-2"></i>Call Now
            </a>
            <a href="#projects" 
               class="w-full sm:w-auto bg-transparent text-white border border-gray-600 hover:border-gold-500 hover:text-gold-500 font-bold py-3.5 px-8 rounded text-center transition duration-300">
                View Our Work
            </a>
            <a href="{{ \App\Models\Setting::get('instagram_url', 'https://instagram.com/hkcartrimming') }}" 
               target="_blank"
               class="w-full sm:w-auto bg-luxury-card text-gray-200 border border-luxury-border hover:text-pink-500 hover:border-pink-500 font-bold py-3.5 px-8 rounded text-center transition duration-300">
                <i class="fa-brands fa-instagram mr-2"></i>Instagram
            </a>
        </div>
    </div>
</section>

<!-- Services Preview Section -->
<section id="services" class="py-24 bg-luxury-bg border-t border-luxury-border relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">Our Expertise</span>
            <h2 class="text-3xl sm:text-5xl font-serif font-bold text-white">Elite Upholstery Services</h2>
            <p class="text-luxury-muted text-sm sm:text-base">
                From complete seat restorations to custom steering wheel wraps, we craft luxury into every stitch.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($services as $service)
                <div class="bg-luxury-card border border-luxury-border rounded-lg overflow-hidden hover:border-gold-500 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                    <div>
                        <!-- Image -->
                        <div class="h-56 bg-gray-900 overflow-hidden relative">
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
                        <div class="p-6 space-y-3">
                            <h3 class="text-xl font-serif font-bold text-white group-hover:text-gold-500 transition duration-300">
                                {{ $service->title }}
                            </h3>
                            <p class="text-sm text-luxury-muted leading-relaxed">
                                {{ $service->short_description }}
                            </p>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <a href="{{ route('services.show', $service->slug) }}" 
                           class="inline-flex items-center text-sm font-semibold text-gold-500 hover:text-white transition duration-300">
                            Explore Service Details <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-luxury-muted">
                    No services found.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Before/After Featured Slider Section -->
@if($featuredProjects->count() > 0)
<section class="py-24 bg-luxury-card border-t border-b border-luxury-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">Transformations</span>
            <h2 class="text-3xl sm:text-5xl font-serif font-bold text-white">Before & After Showcase</h2>
            <p class="text-luxury-muted text-sm sm:text-base">
                Drag the slider to see the dramatic difference custom craftsmanship makes in restoring vehicle cabins.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            @php $featured = $featuredProjects->first(); @endphp
            
            <!-- Comparison Slider -->
            <div class="relative w-full max-w-xl mx-auto aspect-[4/3] rounded-lg overflow-hidden border border-luxury-border shadow-2xl select-none" id="before-after-slider">
                <!-- Before image (underneath) -->
                @if($featured->hasMedia('project_before'))
                    <img src="{{ $featured->getFirstMediaUrl('project_before', 'preview') }}" alt="Before Upholstery" class="absolute inset-0 w-full h-full object-cover">
                @else
                    <img src="https://placehold.co/800x600/1c1917/b91c1c/png?text=Before+State" alt="Before Upholstery" class="absolute inset-0 w-full h-full object-cover">
                @endif
                <span class="absolute top-4 left-4 bg-red-600/90 text-white font-bold text-xs uppercase px-2.5 py-1 rounded tracking-widest z-20">Before</span>

                <!-- After image (overlay with dynamic width) -->
                <div class="absolute inset-0 w-full h-full overflow-hidden" id="after-img-container" style="width: 50%;">
                    @if($featured->hasMedia('project_after'))
                        <img src="{{ $featured->getFirstMediaUrl('project_after', 'preview') }}" alt="After Upholstery" class="absolute inset-0 w-full h-full max-w-none object-cover" id="after-img">
                    @else
                        <img src="https://placehold.co/800x600/1c1917/15803d/png?text=After+State" alt="After Upholstery" class="absolute inset-0 w-full h-full max-w-none object-cover" id="after-img">
                    @endif
                    <span class="absolute top-4 right-4 bg-green-600/90 text-white font-bold text-xs uppercase px-2.5 py-1 rounded tracking-widest z-20">After</span>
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

            <!-- Transformation Text details -->
            <div class="space-y-6">
                <span class="bg-gold-500/10 border border-gold-500/30 text-gold-500 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">Featured Transformation</span>
                <h3 class="text-2xl sm:text-4xl font-serif font-bold text-white">{{ $featured->title }}</h3>
                
                <div class="grid grid-cols-2 gap-4 border-t border-b border-luxury-border py-4 text-sm text-gray-300">
                    <div>
                        <span class="text-xs text-luxury-muted block">Vehicle Model</span>
                        <strong>{{ $featured->vehicle_brand }} {{ $featured->vehicle_model }} ({{ $featured->vehicle_year ?? 'N/A' }})</strong>
                    </div>
                    <div>
                        <span class="text-xs text-luxury-muted block">Service Rendered</span>
                        <strong>{{ $featured->service->title ?? 'Custom Upholstery' }}</strong>
                    </div>
                </div>

                <div class="space-y-3">
                    <h4 class="text-white font-serif font-semibold text-lg">The Solution</h4>
                    <p class="text-luxury-muted text-sm leading-relaxed">
                        {{ $featured->result_summary }}
                    </p>
                </div>

                <div class="pt-4">
                    <a href="{{ route('projects.show', $featured->slug) }}" 
                       class="gold-gradient text-luxury-bg font-bold py-3 px-6 rounded shadow hover:opacity-90 inline-block transition">
                        View Project Case Study
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Slider JS Logic -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slider = document.getElementById('before-after-slider');
        const container = document.getElementById('after-img-container');
        const bar = document.getElementById('slider-bar');
        const input = document.getElementById('slider-range-input');
        const img = document.getElementById('after-img');

        if (slider && container && bar && input) {
            // Resize handler to keep after image proportional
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
@endif

<!-- Latest Customer Projects Section -->
<section id="projects" class="py-24 bg-luxury-bg border-b border-luxury-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 gap-6">
            <div class="space-y-4">
                <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">Our Work</span>
                <h2 class="text-3xl sm:text-5xl font-serif font-bold text-white">Recent Customer Projects</h2>
                <p class="text-luxury-muted text-sm max-w-xl">
                    Explore our latest completed cabin trimming and luxury restoration works.
                </p>
            </div>
            <a href="{{ route('projects.index') }}" 
               class="bg-transparent text-gold-500 hover:text-white border border-gold-500 hover:bg-gold-500 font-bold py-3 px-6 rounded transition">
                View All Case Studies
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($latestProjects as $project)
                <div class="bg-luxury-card border border-luxury-border rounded-lg overflow-hidden hover:border-gold-500 transition-all duration-300 flex flex-col justify-between group shadow-xl">
                    <div>
                        <!-- Main after image -->
                        <div class="h-60 bg-gray-900 overflow-hidden relative">
                            @if($project->hasMedia('project_after'))
                                <img src="{{ $project->getFirstMediaUrl('project_after', 'preview') }}" 
                                     alt="{{ $project->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                                     loading="lazy">
                            @else
                                <img src="https://placehold.co/800x600/1c1917/d4af37/png?text={{ urlencode($project->title) }}" 
                                     alt="{{ $project->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                                     loading="lazy">
                            @endif
                            <span class="absolute bottom-4 left-4 bg-luxury-bg/85 backdrop-blur-sm text-gold-500 font-semibold text-xs px-3 py-1 rounded border border-luxury-border">
                                {{ $project->service->title ?? 'Custom Upholstery' }}
                            </span>
                        </div>

                        <!-- Info -->
                        <div class="p-6 space-y-3">
                            <span class="text-xs font-bold uppercase text-luxury-muted block">
                                {{ $project->vehicle_brand }} {{ $project->vehicle_model }} ({{ $project->vehicle_year ?? 'N/A' }})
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
                            View Case Study <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-luxury-muted font-serif">
                    No custom projects found.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-24 bg-luxury-card border-b border-luxury-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-20 space-y-4">
            <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">Our Core Values</span>
            <h2 class="text-3xl sm:text-5xl font-serif font-bold text-white">Why Choose HK Car Trimming</h2>
            <p class="text-luxury-muted text-sm sm:text-base">
                We set standard benchmarks for high-end automotive cabins.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-center">
            <!-- Item 1 -->
            <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg shadow space-y-4 hover:border-gold-500 transition duration-300">
                <div class="w-16 h-16 mx-auto rounded-full bg-gold-500/10 flex items-center justify-center text-gold-500 text-2xl">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white">Mobile Service</h3>
                <p class="text-sm text-luxury-muted leading-relaxed">
                    Convenient mobile trimming for minor repairs, roof lining replacements, and localized interior fixes across Victoria.
                </p>
            </div>

            <!-- Item 2 -->
            <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg shadow space-y-4 hover:border-gold-500 transition duration-300">
                <div class="w-16 h-16 mx-auto rounded-full bg-gold-500/10 flex items-center justify-center text-gold-500 text-2xl">
                    <i class="fa-solid fa-award"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white">Premium Materials</h3>
                <p class="text-sm text-luxury-muted leading-relaxed">
                    We source only genuine Nappa leather, original Italian Alcantara, and high-performance stitch threads for a long lasting, OEM finish.
                </p>
            </div>

            <!-- Item 3 -->
            <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg shadow space-y-4 hover:border-gold-500 transition duration-300">
                <div class="w-16 h-16 mx-auto rounded-full bg-gold-500/10 flex items-center justify-center text-gold-500 text-2xl">
                    <i class="fa-solid fa-signature"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white">Experienced Craftsmanship</h3>
                <p class="text-sm text-luxury-muted leading-relaxed">
                    Years of specializing in luxury and sports cars interior designs. Restoring the luxury cabin feel is our ultimate passion.
                </p>
            </div>

            <!-- Item 4 -->
            <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg shadow space-y-4 hover:border-gold-500 transition duration-300">
                <div class="w-16 h-16 mx-auto rounded-full bg-gold-500/10 flex items-center justify-center text-gold-500 text-2xl">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white">Fast Turnaround</h3>
                <p class="text-sm text-luxury-muted leading-relaxed">
                    Most standard roof lining replacements and steering wheel wraps completed within a single day without cutting corners.
                </p>
            </div>

            <!-- Item 5 -->
            <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg shadow space-y-4 hover:border-gold-500 transition duration-300">
                <div class="w-16 h-16 mx-auto rounded-full bg-gold-500/10 flex items-center justify-center text-gold-500 text-2xl">
                    <i class="fa-solid fa-microscope"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white">Attention To Detail</h3>
                <p class="text-sm text-luxury-muted leading-relaxed">
                    Meticulous double-stitch alignment, secure leather stretching, and custom foam bolstering modifications for flawless results.
                </p>
            </div>

            <!-- Item 6 -->
            <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg shadow space-y-4 hover:border-gold-500 transition duration-300">
                <div class="w-16 h-16 mx-auto rounded-full bg-gold-500/10 flex items-center justify-center text-gold-500 text-2xl">
                    <i class="fa-solid fa-face-smile"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white">Customer Satisfaction</h3>
                <p class="text-sm text-luxury-muted leading-relaxed">
                    Backed by numerous 5-star ratings and a warranty on craftsmanship quality. We don't stop until you love it.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Instagram Feed Section -->
<section class="py-24 bg-luxury-bg border-b border-luxury-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <span class="text-gold-500 text-xs font-bold uppercase tracking-widest"><i class="fa-brands fa-instagram mr-1.5"></i>Social Feed</span>
            <h2 class="text-3xl sm:text-5xl font-serif font-bold text-white">Follow Our Work on Instagram</h2>
            <p class="text-luxury-muted text-sm">
                Get daily updates from our workshop and see custom stitching transformations. Follow <a href="{{ \App\Models\Setting::get('instagram_url', 'https://instagram.com/hkcartrimming') }}" target="_blank" class="text-gold-500 font-semibold hover:underline">@hkcartrimming</a>.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse($instagramPosts as $post)
                <a href="{{ $post->permalink }}" target="_blank" class="block bg-luxury-card border border-luxury-border rounded-lg overflow-hidden group hover:border-gold-500 transition duration-300 relative aspect-square shadow">
                    <img src="{{ $post->media_url }}" alt="Instagram Post" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center p-4">
                        <div class="text-center space-y-2">
                            <i class="fa-brands fa-instagram text-white text-3xl"></i>
                            <p class="text-xs text-gray-200 line-clamp-3 px-2">
                                {{ $post->caption }}
                            </p>
                        </div>
                    </div>
                </a>
            @empty
                <!-- Fallback Mock Instagram Grid if no posts synced -->
                @for($i = 1; $i <= 4; $i++)
                    <div class="bg-luxury-card border border-luxury-border rounded-lg overflow-hidden aspect-square flex flex-col items-center justify-center text-luxury-muted">
                        <i class="fa-brands fa-instagram text-3xl mb-2 opacity-55"></i>
                        <span class="text-xs">Follow @hkcartrimming</span>
                    </div>
                @endfor
            @endforelse
        </div>
    </div>
</section>

<!-- Contact Form / CTA Section -->
<section id="contact" class="py-24 bg-luxury-card border-b border-luxury-border relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            
            <!-- Contact Details & Map -->
            <div class="space-y-8">
                <div class="space-y-4">
                    <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">Get in Touch</span>
                    <h2 class="text-3xl sm:text-5xl font-serif font-bold text-white">Book an Appointment</h2>
                    <p class="text-luxury-muted text-sm sm:text-base leading-relaxed">
                        Ready to elevate your driving experience? Contact us for a free quote or consult. We operate from our workshop in Victoria, Australia, and offer mobile support for specific repairs.
                    </p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded bg-luxury-bg border border-luxury-border flex items-center justify-center text-gold-500 text-lg flex-shrink-0">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <span class="text-xs text-luxury-muted block">Direct Phone Line</span>
                            <a href="tel:{{ str_replace(' ', '', \App\Models\Setting::get('phone', '0426 141 315')) }}" class="text-white hover:text-gold-500 font-bold transition">
                                {{ \App\Models\Setting::get('phone', '0426 141 315') }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded bg-luxury-bg border border-luxury-border flex items-center justify-center text-gold-500 text-lg flex-shrink-0">
                            <i class="fa-brands fa-whatsapp text-green-500"></i>
                        </div>
                        <div>
                            <span class="text-xs text-luxury-muted block">WhatsApp Support</span>
                            <a href="https://wa.me/{{ str_replace(' ', '', \App\Models\Setting::get('whatsapp_number', '0426141315')) }}" target="_blank" class="text-white hover:text-gold-500 font-bold transition">
                                Send WhatsApp Message
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded bg-luxury-bg border border-luxury-border flex items-center justify-center text-gold-500 text-lg flex-shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <span class="text-xs text-luxury-muted block">Workshop Location</span>
                            <span class="text-white font-semibold">
                                {{ \App\Models\Setting::get('address', 'Victoria, Australia') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Google Maps Embed -->
                <div class="w-full h-80 bg-gray-900 border border-luxury-border rounded-lg overflow-hidden shadow">
                    <iframe src="{{ \App\Models\Setting::get('google_maps_embed_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m12!1m3!1d3221376.104273574!2d141.28420443912952!3d-37.00938446272583!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad646b5d2ba4df7%3A0x40579a7b10f2bb0!2sVictoria%2C%20Australia!5e0!3m2!1sen!2sus!4v1714500000000!5m2!1sen!2sus') }}" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- Form -->
            <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg shadow-2xl space-y-6">
                <h3 class="text-2xl font-serif font-bold text-white">Send Us a Message</h3>
                
                @if(session('success'))
                    <div class="p-4 bg-green-500/10 border border-green-500/30 text-green-400 rounded text-sm flex items-start space-x-3">
                        <i class="fa-solid fa-circle-check mt-0.5 text-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="p-4 bg-red-500/10 border border-red-500/30 text-red-400 rounded text-sm flex items-start space-x-3">
                        <i class="fa-solid fa-circle-xmark mt-0.5 text-lg"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="source" value="Homepage Inquiry Form">
                    <input type="hidden" name="page_url" value="{{ url()->current() }}">

                    <div>
                        <label for="name" class="block text-xs uppercase tracking-wider text-luxury-muted font-bold mb-1.5">Full Name *</label>
                        <input type="text" id="name" name="name" required value="{{ old('name') }}"
                               class="w-full bg-luxury-card border border-luxury-border rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition" 
                               placeholder="e.g. Abdullah Sasa">
                        @error('name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="block text-xs uppercase tracking-wider text-luxury-muted font-bold mb-1.5">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}"
                                   class="w-full bg-luxury-card border border-luxury-border rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition" 
                                   placeholder="e.g. 0426 141 315">
                            @error('phone')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-xs uppercase tracking-wider text-luxury-muted font-bold mb-1.5">Email Address (Optional)</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="w-full bg-luxury-card border border-luxury-border rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition" 
                                   placeholder="e.g. user@gmail.com">
                            @error('email')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-xs uppercase tracking-wider text-luxury-muted font-bold mb-1.5">Your Message / Trim Request *</label>
                        <textarea id="message" name="message" required rows="5"
                                  class="w-full bg-luxury-card border border-luxury-border rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition" 
                                  placeholder="Describe the trim work you need (e.g. roof lining sagged, wrap steering wheel in black Alcantara)...">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" 
                            class="w-full gold-gradient text-luxury-bg font-bold py-3.5 px-6 rounded border border-gold-500 shadow-lg text-center hover:opacity-90 hover:scale-[1.01] transform transition duration-300">
                        <i class="fa-solid fa-paper-plane mr-2"></i>Send Booking Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
