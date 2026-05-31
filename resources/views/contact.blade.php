@extends('layouts.app')

@section('meta_title', 'Contact HK Car Trimming | Custom Car Upholstery Victoria')
@section('meta_description', 'Book an appointment with HK Car Trimming. Located in Victoria, Australia. Call us on 0422 279 416 or send an online quote inquiry for leather repairs, steering wheels, and roof lining.')

@section('content')
<!-- Header Page Banner -->
<section class="py-16 bg-luxury-card border-b border-luxury-border relative text-center">
    <div class="absolute inset-0 bg-gradient-to-r from-gold-500/5 via-transparent to-gold-500/5 pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <span class="text-gold-500 text-xs font-bold uppercase tracking-widest font-semibold">Get a Quote</span>
        <h1 class="text-3xl sm:text-5xl font-serif font-bold text-white tracking-tight">Contact Us</h1>
        <p class="text-luxury-muted text-sm sm:text-base max-w-xl mx-auto">
            Ready to upgrade your vehicle's cabin? Speak with our team or fill out our online inquiry form.
        </p>
    </div>
</section>

<!-- Main Details and Form -->
<section class="py-24 bg-luxury-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            
            <!-- Contact Details & Hours -->
            <div class="space-y-8">
                <div class="space-y-4">
                    <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">Connect Directly</span>
                    <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white">Workshop & Mobile Enquiries</h2>
                    <p class="text-luxury-muted text-sm sm:text-base leading-relaxed">
                        We welcome enquiries for all types of custom trimming and restorations. Call us directly or drop us a message on WhatsApp for a quick estimate.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                    <div class="p-6 bg-luxury-card border border-luxury-border rounded-lg space-y-3 shadow">
                        <i class="fa-solid fa-phone text-gold-500 text-2xl"></i>
                        <h4 class="text-white font-serif font-semibold text-lg">Call Us</h4>
                        <p class="text-xs text-luxury-muted">Direct bookings line:</p>
                        <a href="tel:{{ str_replace(' ', '', \App\Models\Setting::get('phone', '0422 279 416')) }}" class="text-white font-bold hover:text-gold-500 transition block text-base">
                            {{ \App\Models\Setting::get('phone', '0422 279 416') }}
                        </a>
                    </div>

                    <div class="p-6 bg-luxury-card border border-luxury-border rounded-lg space-y-3 shadow">
                        <i class="fa-brands fa-whatsapp text-green-500 text-2xl"></i>
                        <h4 class="text-white font-serif font-semibold text-lg">WhatsApp</h4>
                        <p class="text-xs text-luxury-muted">Quick mobile photos/messages:</p>
                        <a href="https://wa.me/{{ str_replace(' ', '', \App\Models\Setting::get('whatsapp_number', '0422279416')) }}" target="_blank" class="text-white font-bold hover:text-gold-500 transition block text-base">
                            Send Message
                        </a>
                    </div>

                    <div class="p-6 bg-luxury-card border border-luxury-border rounded-lg space-y-3 shadow">
                        <i class="fa-solid fa-location-dot text-gold-500 text-2xl"></i>
                        <h4 class="text-white font-serif font-semibold text-lg">Location</h4>
                        <p class="text-xs text-luxury-muted">Workshop location:</p>
                        <span class="text-white font-semibold block text-sm">
                            {{ \App\Models\Setting::get('address', 'Victoria, Australia') }}
                        </span>
                    </div>

                    <div class="p-6 bg-luxury-card border border-luxury-border rounded-lg space-y-3 shadow">
                        <i class="fa-brands fa-instagram text-[#E1306C] text-2xl"></i>
                        <h4 class="text-white font-serif font-semibold text-lg">Instagram</h4>
                        <p class="text-xs text-luxury-muted">DM us work photos:</p>
                        <a href="{{ \App\Models\Setting::get('instagram_url', 'https://instagram.com/hkcartrimming') }}" target="_blank" class="text-white font-bold hover:text-gold-500 transition block text-sm">
                            @hkcartrimming
                        </a>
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

            <!-- Booking form Card -->
            <div class="p-8 bg-luxury-card border border-luxury-border rounded-lg shadow-2xl space-y-6">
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
                    <input type="hidden" name="source" value="Contact Page Form">
                    <input type="hidden" name="page_url" value="{{ url()->current() }}">

                    <div>
                        <label for="name" class="block text-xs uppercase tracking-wider text-luxury-muted font-bold mb-1.5">Full Name *</label>
                        <input type="text" id="name" name="name" required value="{{ old('name') }}"
                               class="w-full bg-luxury-bg border border-luxury-border rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition" 
                               placeholder="e.g. Abdullah Sasa">
                        @error('name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="block text-xs uppercase tracking-wider text-luxury-muted font-bold mb-1.5">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}"
                                   class="w-full bg-luxury-bg border border-luxury-border rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition" 
                                   placeholder="e.g. 0422 279 416">
                            @error('phone')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-xs uppercase tracking-wider text-luxury-muted font-bold mb-1.5">Email Address (Optional)</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="w-full bg-luxury-bg border border-luxury-border rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition" 
                                   placeholder="e.g. user@gmail.com">
                            @error('email')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-xs uppercase tracking-wider text-luxury-muted font-bold mb-1.5">Your Message / Trim Request *</label>
                        <textarea id="message" name="message" required rows="6"
                                  class="w-full bg-luxury-bg border border-luxury-border rounded px-4 py-3 text-white focus:outline-none focus:border-gold-500 transition" 
                                  placeholder="Describe what parts of your vehicle need trimming, vehicle year, make and model details...">{{ old('message', request('ref') ? 'I would like a quote for ' . str_replace('-', ' ', request('ref')) . ' upholstery.' : '') }}</textarea>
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
