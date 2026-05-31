@extends('layouts.app')

@section('meta_title', 'About Our Premium Car Upholstery Workshop | HK Car Trimming')
@section('meta_description', 'Learn about HK Car Trimming, Victoria\'s luxury auto upholstery specialists. Discover our dedication to genuine leather restoration, Alcantara steering wheels, and roof lining replacements.')

@section('content')
<!-- Header Page Banner -->
<section class="py-16 bg-luxury-card border-b border-luxury-border relative text-center">
    <div class="absolute inset-0 bg-gradient-to-r from-gold-500/5 via-transparent to-gold-500/5 pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <span class="text-gold-500 text-xs font-bold uppercase tracking-widest font-semibold">Our Story</span>
        <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight">About HK Car Trimming</h1>
        <p class="text-luxury-muted text-sm sm:text-base max-w-xl mx-auto">
            Victoria's premier destination for custom automotive trimming and cabin restoration.
        </p>
    </div>
</section>

<!-- Company Info -->
<section class="py-24 bg-luxury-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- About image / details -->
            <div class="w-full h-96 bg-gray-900 border border-luxury-border rounded-lg overflow-hidden shadow-2xl relative">
                <img src="{{ asset('images/hero-banner.png') }}" 
                     alt="HK Car Trimming craft workspace" 
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-6">
                    <div class="space-y-1">
                        <span class="text-gold-500 text-xs uppercase tracking-wider font-semibold">Expert Trimming</span>
                        <h3 class="text-white font-serif font-bold text-xl">Crafted to Perfection</h3>
                    </div>
                </div>
            </div>

            <!-- About Text -->
            <div class="space-y-6">
                <span class="text-gold-500 text-xs uppercase tracking-widest font-bold">Uncompromising Quality</span>
                <h2 class="text-3xl sm:text-4xl font-serif font-bold text-white">We Trim It. You Love It.</h2>
                <div class="space-y-4 text-sm text-gray-300 leading-relaxed">
                    <p>
                        Established in Victoria, **HK Car Trimming** was built on a single, core philosophy: delivering high-end, premium automotive interior solutions that exceed factory standards. Specializing in luxury passenger cars, sports cars, classics, and utility vehicles, we have earned a reputation for combining meticulous hand-stitching with cutting-edge automotive design.
                    </p>
                    <p>
                        We understand that a vehicle’s interior is more than just seats and panels; it’s where you experience the drive. Whether we are replacing sagging roof linings, wrapping sports steering wheels in premium Italian Alcantara, or executing complete custom leather restorations, we bring absolute precision and attention to detail to every thread.
                    </p>
                    <p>
                        Our workshop only selects premium automotive-grade leathers, genuine Alcantara, and ultraviolet-resistant threads to guarantee a durable, long-lasting restoration that preserves or increases the resale value of your vehicle.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-20 bg-luxury-card border-t border-b border-luxury-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">Our Blueprint</span>
            <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white">Our Crafting Philosophy</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg space-y-4 shadow">
                <div class="w-12 h-12 rounded bg-gold-500/10 flex items-center justify-center text-gold-500 text-xl">
                    <i class="fa-solid fa-circle-notch"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white">Meticulous Precision</h3>
                <p class="text-sm text-luxury-muted leading-relaxed">
                    Every seam is aligned, and every stitch is tensioned perfectly by hand. We match OEM stitching patterns or build custom designs to exact client specifications.
                </p>
            </div>

            <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg space-y-4 shadow">
                <div class="w-12 h-12 rounded bg-gold-500/10 flex items-center justify-center text-gold-500 text-xl">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white">Premium Materials Only</h3>
                <p class="text-sm text-luxury-muted leading-relaxed">
                    We refuse to use cheap synthetic coverings. We source genuine, certified leather hides, original Alcantara materials, and top-tier foam paddings.
                </p>
            </div>

            <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg space-y-4 shadow">
                <div class="w-12 h-12 rounded bg-gold-500/10 flex items-center justify-center text-gold-500 text-xl">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <h3 class="text-xl font-serif font-bold text-white">Convenient Timelines</h3>
                <p class="text-sm text-luxury-muted leading-relaxed">
                    We understand your time is valuable. We optimize workflows to return cars as quickly as possible without ever compromising the quality of the finish.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to action block -->
<section class="py-24 bg-luxury-bg text-center">
    <div class="max-w-4xl mx-auto px-4 space-y-6">
        <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white">Experience the HK Car Trimming Difference</h2>
        <p class="text-luxury-muted text-sm sm:text-base max-w-xl mx-auto">
            Ready to upgrade your driving workspace? Speak with our head trimming expert today and explore options for your vehicle.
        </p>
        <div class="flex justify-center pt-2">
            <a href="{{ route('contact') }}" 
               class="gold-gradient text-luxury-bg font-bold py-3.5 px-8 rounded border border-gold-500 shadow-lg text-center hover:opacity-90 transform transition hover:scale-105 duration-300">
                <i class="fa-solid fa-paper-plane mr-2"></i>Contact Us For a Quote
            </a>
        </div>
    </div>
</section>
@endsection
