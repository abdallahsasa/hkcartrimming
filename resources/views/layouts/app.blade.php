<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Dynamic SEO Meta Tags -->
    <title>
        @yield('meta_title', \App\Models\Setting::get('meta_title', 'HK Car Trimming | Premium Car Upholstery & Custom Upholstery Victoria'))
    </title>
    <meta name="description"
        content="@yield('meta_description', \App\Models\Setting::get('meta_description', 'Transforming vehicle interiors with premium materials and expert craftsmanship. Custom car seat upholstery, steering wheel wrapping, and roof lining in Victoria, Australia.'))">

    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title"
        content="@yield('meta_title', \App\Models\Setting::get('meta_title', 'HK Car Trimming | Premium Car Upholstery'))">
    <meta property="og:description"
        content="@yield('meta_description', \App\Models\Setting::get('meta_description', 'Transforming vehicle interiors with premium materials and expert craftsmanship.'))">
    <meta property="og:image" content="@yield('og_image', asset('images/og-share.jpeg'))">
    <meta property="og:image:secure_url" content="@yield('og_image', asset('images/og-share.jpeg'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title"
        content="@yield('meta_title', \App\Models\Setting::get('meta_title', 'HK Car Trimming | Premium Car Upholstery'))">
    <meta property="twitter:description"
        content="@yield('meta_description', \App\Models\Setting::get('meta_description', 'Transforming vehicle interiors with premium materials and expert craftsmanship.'))">
    <meta property="twitter:image" content="@yield('og_image', asset('images/og-share.jpg'))">

    <!-- Fonts (Google Fonts) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Cairo:wght@300;400;600;700&display=swap"
        rel="stylesheet">

    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Scripts and CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Dynamic Google Analytics tracker (validated Measurement ID only, no raw script injection) -->
    @php
        $gaMeasurementId = \App\Support\HtmlSanitizer::extractGoogleAnalyticsId(\App\Models\Setting::get('google_analytics_code', ''));
    @endphp
    @if($gaMeasurementId)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($gaMeasurementId) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($gaMeasurementId));
        </script>
    @endif

    <!-- LocalBusiness JSON-LD Structured Data for Local SEO -->
    @php
        $localBusinessSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'AutoBodyShop',
            'name' => \App\Models\Setting::get('business_name', 'HK Car Trimming'),
            'image' => asset('images/logo.png'),
            '@id' => url('/'),
            'url' => url('/'),
            'telephone' => \App\Models\Setting::get('phone', '0426 141 315'),
            'priceRange' => '$$',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => \App\Models\Setting::get('address_street', 'Victoria'),
                'addressLocality' => 'Victoria',
                'addressRegion' => 'VIC',
                'postalCode' => '3000',
                'addressCountry' => 'AU',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => -37.8136,
                'longitude' => 144.9631,
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens' => '09:00',
                    'closes' => '17:00',
                ],
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Saturday'],
                    'opens' => '09:00',
                    'closes' => '16:00',
                ],
            ],
            'sameAs' => [
                \App\Models\Setting::get('instagram_url', 'https://instagram.com/hkcartrimming'),
                \App\Models\Setting::get('tiktok_url', 'https://tiktok.com/@hkcartrimming'),
                \App\Models\Setting::get('facebook_url', 'https://facebook.com/hkcartrimming'),
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($localBusinessSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

    @yield('schema_markup')

    <style>
        /* Apply Cairo font dynamically to Arabic language tags */
        html[dir="rtl"],
        html[dir="rtl"] body {
            font-family: 'Cairo', 'Inter', sans-serif !important;
        }
    </style>
</head>

<body class="bg-luxury-bg text-gray-100 flex flex-col min-h-screen leather-overlay">

    <!-- Sticky Header -->
    <header class="sticky top-0 z-50 bg-luxury-bg/95 backdrop-blur-md border-b border-luxury-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo / Title -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3">
                        <img src="{{ asset('images/logo.png') }}" alt="{{ \App\Models\Setting::get('business_name', 'HK Car Trimming') }}" class="h-12 w-auto object-contain gold-glow">
                        <div class="flex flex-col">
                            <span class="text-xl font-serif font-bold tracking-wider gold-text-gradient gold-glow">HK</span>
                            <span class="text-[9px] font-semibold tracking-widest text-gray-300 uppercase -mt-1">
                                {{ app()->getLocale() === 'ar' ? 'لتنجيد السيارات' : 'CAR TRIMMING' }}
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex space-x-8 items-center text-sm font-medium tracking-wide uppercase">
                    <a href="{{ route('home') }}"
                        class="text-gray-300 hover:text-gold-500 transition-colors py-2 {{ request()->routeIs('home') ? 'border-b-2 border-gold-500 text-gold-500' : '' }}">{{ __('Home') }}</a>
                    <a href="{{ route('services.index') }}"
                        class="text-gray-300 hover:text-gold-500 transition-colors py-2 {{ request()->routeIs('services.*') ? 'border-b-2 border-gold-500 text-gold-500' : '' }}">{{ __('Services') }}</a>
                    <a href="{{ route('projects.index') }}"
                        class="text-gray-300 hover:text-gold-500 transition-colors py-2 {{ request()->routeIs('projects.*') ? 'border-b-2 border-gold-500 text-gold-500' : '' }}">{{ __('Projects') }}</a>
                    <a href="{{ route('gallery') }}"
                        class="text-gray-300 hover:text-gold-500 transition-colors py-2 {{ request()->routeIs('gallery') ? 'border-b-2 border-gold-500 text-gold-500' : '' }}">{{ __('Gallery') }}</a>
                    <a href="{{ route('blog.index') }}"
                        class="text-gray-300 hover:text-gold-500 transition-colors py-2 {{ request()->routeIs('blog.*') ? 'border-b-2 border-gold-500 text-gold-500' : '' }}">{{ __('Blog') }}</a>
                    <a href="{{ route('about') }}"
                        class="text-gray-300 hover:text-gold-500 transition-colors py-2 {{ request()->routeIs('about') ? 'border-b-2 border-gold-500 text-gold-500' : '' }}">{{ __('About') }}</a>
                    <a href="{{ route('contact') }}"
                        class="text-gray-300 hover:text-gold-500 transition-colors py-2 {{ request()->routeIs('contact') ? 'border-b-2 border-gold-500 text-gold-500' : '' }}">{{ __('Contact') }}</a>

                    <!-- Language Switcher Button -->
                    @if($currentLocale === 'en')
                        <a href="{{ route(request()->route()->getName() ?? 'home', array_merge(request()->route()->parameters(), ['locale' => 'ar'])) }}"
                            class="text-gold-500 border border-gold-500/30 hover:border-gold-500 px-3 py-1 rounded text-xs font-bold transition">
                            العربية
                        </a>
                    @else
                        <a href="{{ route(request()->route()->getName() ?? 'home', array_merge(request()->route()->parameters(), ['locale' => 'en'])) }}"
                            class="text-gold-500 border border-gold-500/30 hover:border-gold-500 px-3 py-1 rounded text-xs font-bold transition">
                            English
                        </a>
                    @endif
                </nav>

                <!-- Desktop CTA -->
                <div class="hidden md:block">
                    <a href="tel:{{ str_replace(' ', '', \App\Models\Setting::get('phone', '0426 141 315')) }}"
                        class="gold-gradient text-luxury-bg font-bold py-2.5 px-6 rounded border border-gold-500 shadow hover:opacity-90 hover:scale-105 transform transition duration-300">
                        <i class="fa-solid fa-phone mr-2"></i>{{ \App\Models\Setting::get('phone', '0426 141 315') }}
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" type="button"
                        class="text-gray-400 hover:text-white focus:outline-none" aria-label="Toggle Navigation">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-luxury-card border-b border-luxury-border">
            <div class="px-2 pt-2 pb-4 space-y-1 sm:px-3 text-center">
                <a href="{{ route('home') }}"
                    class="block px-3 py-2.5 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'bg-luxury-bg text-gold-500 font-semibold' : 'text-gray-300 hover:bg-luxury-bg' }}">{{ __('Home') }}</a>
                <a href="{{ route('services.index') }}"
                    class="block px-3 py-2.5 rounded-md text-base font-medium {{ request()->routeIs('services.*') ? 'bg-luxury-bg text-gold-500 font-semibold' : 'text-gray-300 hover:bg-luxury-bg' }}">{{ __('Services') }}</a>
                <a href="{{ route('projects.index') }}"
                    class="block px-3 py-2.5 rounded-md text-base font-medium {{ request()->routeIs('projects.*') ? 'bg-luxury-bg text-gold-500 font-semibold' : 'text-gray-300 hover:bg-luxury-bg' }}">{{ __('Projects') }}</a>
                <a href="{{ route('gallery') }}"
                    class="block px-3 py-2.5 rounded-md text-base font-medium {{ request()->routeIs('gallery') ? 'bg-luxury-bg text-gold-500 font-semibold' : 'text-gray-300 hover:bg-luxury-bg' }}">{{ __('Gallery') }}</a>
                <a href="{{ route('blog.index') }}"
                    class="block px-3 py-2.5 rounded-md text-base font-medium {{ request()->routeIs('blog.*') ? 'bg-luxury-bg text-gold-500 font-semibold' : 'text-gray-300 hover:bg-luxury-bg' }}">{{ __('Blog') }}</a>
                <a href="{{ route('about') }}"
                    class="block px-3 py-2.5 rounded-md text-base font-medium {{ request()->routeIs('about') ? 'bg-luxury-bg text-gold-500 font-semibold' : 'text-gray-300 hover:bg-luxury-bg' }}">{{ __('About') }}</a>
                <a href="{{ route('contact') }}"
                    class="block px-3 py-2.5 rounded-md text-base font-medium {{ request()->routeIs('contact') ? 'bg-luxury-bg text-gold-500 font-semibold' : 'text-gray-300 hover:bg-luxury-bg' }}">{{ __('Contact') }}</a>

                <!-- Mobile Language Switch -->
                <div class="pt-4 border-t border-luxury-border">
                    @if($currentLocale === 'en')
                        <a href="{{ route(request()->route()->getName() ?? 'home', array_merge(request()->route()->parameters(), ['locale' => 'ar'])) }}"
                            class="block px-3 py-2.5 text-gold-500 font-bold uppercase tracking-wider text-base">
                            العربية
                        </a>
                    @else
                        <a href="{{ route(request()->route()->getName() ?? 'home', array_merge(request()->route()->parameters(), ['locale' => 'en'])) }}"
                            class="block px-3 py-2.5 text-gold-500 font-bold uppercase tracking-wider text-base">
                            English
                        </a>
                    @endif
                </div>

                <div class="mt-4 px-4">
                    <a href="tel:{{ str_replace(' ', '', \App\Models\Setting::get('phone', '0426 141 315')) }}"
                        class="block w-full gold-gradient text-luxury-bg font-bold py-3 rounded border border-gold-500 shadow">
                        <i class="fa-solid fa-phone mr-2"></i>{{ __('Call Now') }}
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-luxury-card border-t border-luxury-border pt-16 pb-24 md:pb-12 text-gray-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Branding column -->
                <div class="space-y-4 col-span-1 md:col-span-1">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3">
                        <img src="{{ asset('images/logo.png') }}" alt="{{ \App\Models\Setting::get('business_name', 'HK Car Trimming') }}" class="h-12 w-auto object-contain">
                        <div class="flex flex-col">
                            <span class="text-xl font-serif font-bold tracking-wider gold-text-gradient">HK</span>
                            <span class="text-[9px] font-semibold tracking-widest text-gray-300 uppercase -mt-1">
                                {{ app()->getLocale() === 'ar' ? 'لتنجيد السيارات' : 'CAR TRIMMING' }}
                            </span>
                        </div>
                    </a>
                    <p class="text-sm text-luxury-muted">
                        {{ app()->getLocale() === 'ar' ? 'نحن ننجدها. وأنت تعشقها.' : \App\Models\Setting::get('tagline', 'We Trim It. You Love It.') }}
                    </p>
                    <p class="text-xs text-luxury-muted">
                        {{ app()->getLocale() === 'ar' ? 'تعديل مقصورات السيارات بمواد فاخرة وحرفية خبيرة. فيكتوريا، أستراليا.' : 'Transforming vehicle interiors with premium materials and expert craftsmanship. Victoria, Australia.' }}
                    </p>
                    <div class="flex space-x-4 pt-2">
                        <a href="{{ \App\Models\Setting::get('instagram_url', 'https://instagram.com/hkcartrimming') }}"
                            target="_blank" class="text-gray-400 hover:text-gold-500 text-xl transition-colors"
                            title="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="{{ \App\Models\Setting::get('facebook_url', 'https://facebook.com/hkcartrimming') }}"
                            target="_blank" class="text-gray-400 hover:text-gold-500 text-xl transition-colors"
                            title="Facebook">
                            <i class="fa-brands fa-facebook"></i>
                        </a>
                        <a href="{{ \App\Models\Setting::get('tiktok_url', 'https://tiktok.com/@hkcartrimming') }}"
                            target="_blank" class="text-gray-400 hover:text-gold-500 text-xl transition-colors"
                            title="TikTok">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                        <a href="https://wa.me/{{ str_replace(' ', '', \App\Models\Setting::get('whatsapp_number', '0426141315')) }}"
                            target="_blank" class="text-gray-400 hover:text-gold-500 text-xl transition-colors"
                            title="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick links -->
                <div>
                    <h4 class="text-white font-serif font-semibold tracking-wide mb-4 text-lg">{{ __('Quick Links') }}
                    </h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}"
                                class="hover:text-gold-500 transition-colors">{{ __('Home') }}</a></li>
                        <li><a href="{{ route('services.index') }}"
                                class="hover:text-gold-500 transition-colors">{{ __('Services') }}</a></li>
                        <li><a href="{{ route('projects.index') }}"
                                class="hover:text-gold-500 transition-colors">{{ __('Projects') }}</a></li>
                        <li><a href="{{ route('gallery') }}"
                                class="hover:text-gold-500 transition-colors">{{ __('Gallery') }}</a></li>
                        <li><a href="{{ route('blog.index') }}"
                                class="hover:text-gold-500 transition-colors">{{ __('Blog') }}</a></li>
                        <li><a href="{{ route('about') }}"
                                class="hover:text-gold-500 transition-colors">{{ __('About') }}</a></li>
                        <li><a href="{{ route('contact') }}"
                                class="hover:text-gold-500 transition-colors">{{ __('Contact') }}</a></li>
                    </ul>
                </div>

                <!-- Contact details -->
                <div>
                    <h4 class="text-white font-serif font-semibold tracking-wide mb-4 text-lg">{{ __('Contact Us') }}
                    </h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start space-x-3">
                            <i class="fa-solid fa-phone text-gold-500 mt-1"></i>
                            <a href="tel:{{ str_replace(' ', '', \App\Models\Setting::get('phone', '0426 141 315')) }}"
                                class="hover:text-gold-500 transition-colors">
                                {{ \App\Models\Setting::get('phone', '0426 141 315') }}
                            </a>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fa-solid fa-envelope text-gold-500 mt-1"></i>
                            <a href="mailto:{{ \App\Models\Setting::get('email', 'info@hkcartrimming.com.au') }}"
                                class="hover:text-gold-500 transition-colors">
                                {{ \App\Models\Setting::get('email', 'info@hkcartrimming.com.au') }}
                            </a>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fa-solid fa-location-dot text-gold-500 mt-1"></i>
                            <span>{{ \App\Models\Setting::get('address', 'Victoria, Australia') }}</span>
                        </li>
                    </ul>
                </div>

                <!-- Operating hours -->
                <div>
                    <h4 class="text-white font-serif font-semibold tracking-wide mb-4 text-lg">
                        {{ __('Business Hours') }}</h4>
                    <ul class="space-y-2 text-sm text-luxury-muted">
                        @if(app()->getLocale() === 'ar')
                            <li class="flex justify-between"><span>الاثنين - الجمعة:</span><span>9:00 صباحًا - 5:00
                                    مساءً</span></li>
                            <li class="flex justify-between"><span>السبت:</span><span>9:00 صباحًا - 4:00 مساءً</span></li>
                            <li class="flex justify-between"><span>الأحد:</span><span>مغلق</span></li>
                        @else
                            {!! \App\Support\HtmlSanitizer::sanitize(\App\Models\Setting::get('business_hours_html', '
                                <li class="flex justify-between"><span>Mon - Fri:</span><span>9:00 AM - 5:00 PM</span></li>
                                <li class="flex justify-between"><span>Saturday:</span><span>9:00 AM - 4:00 PM</span></li>
                                <li class="flex justify-between"><span>Sunday:</span><span>Closed</span></li>
                                ')) !!}
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Footer copyright -->
            <div
                class="mt-12 pt-8 border-t border-luxury-border text-center text-xs text-luxury-muted flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <p>
                    @if(app()->getLocale() === 'ar')
                        &copy; {{ date('Y') }} إتش كيه لتنجيد السيارات. كل الحقوق محفوظة. صُنع بواسطة <a
                            href="https://threedigitsoftware.com" target="_blank" rel="noopener noreferrer"
                            class="hover:text-gold-500 transition-colors font-semibold">Three Digit Software</a>
                    @else
                        &copy; {{ date('Y') }} HK Car Trimming. All Rights Reserved. Made by <a
                            href="https://threedigitsoftware.com" target="_blank" rel="noopener noreferrer"
                            class="hover:text-gold-500 transition-colors font-semibold">Three Digit Software</a>
                    @endif
                </p>
                <div class="flex space-x-4">
                    <a href="{{ route('sitemap') }}"
                        class="hover:text-gold-500 transition-colors">{{ __('Sitemap') }}</a>
                    <span>|</span>
                    <a href="{{ route('coming-soon') }}"
                        class="hover:text-gold-500 transition-colors">{{ __('Coming Soon') }}</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- STICKY MOBILE CALL / WHATSAPP / INSTAGRAM BAR -->
    <div
        class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-luxury-bg border-t border-luxury-border flex h-16 divide-x divide-luxury-border">
        <!-- Call Button -->
        <a href="tel:{{ str_replace(' ', '', \App\Models\Setting::get('phone', '0426 141 315')) }}"
            class="flex-1 flex flex-col items-center justify-center text-gray-300 active:text-gold-500 bg-luxury-card transition">
            <i class="fa-solid fa-phone text-lg mb-1"></i>
            <span class="text-[10px] uppercase font-bold tracking-wider">{{ __('Call') }}</span>
        </a>

        <!-- WhatsApp Button -->
        <a href="https://wa.me/{{ str_replace(' ', '', \App\Models\Setting::get('whatsapp_number', '0426141315')) }}"
            target="_blank"
            class="flex-1 flex flex-col items-center justify-center text-[#25D366] active:text-[#128C7E] bg-luxury-card transition">
            <i class="fa-brands fa-whatsapp text-xl mb-0.5"></i>
            <span class="text-[10px] uppercase font-bold tracking-wider text-gray-300">{{ __('WhatsApp') }}</span>
        </a>

        <!-- Instagram Button -->
        <a href="{{ \App\Models\Setting::get('instagram_url', 'https://instagram.com/hkcartrimming') }}" target="_blank"
            class="flex-1 flex flex-col items-center justify-center text-[#E1306C] active:text-[#C13584] bg-luxury-card transition">
            <i class="fa-brands fa-instagram text-xl mb-0.5"></i>
            <span class="text-[10px] uppercase font-bold tracking-wider text-gray-300">{{ __('Instagram') }}</span>
        </a>

        <!-- TikTok Button -->
        <a href="{{ \App\Models\Setting::get('tiktok_url', 'https://tiktok.com/@hkcartrimming') }}" target="_blank"
            class="flex-1 flex flex-col items-center justify-center text-white active:text-gray-300 bg-luxury-card transition">
            <i class="fa-brands fa-tiktok text-xl mb-0.5"></i>
            <span class="text-[10px] uppercase font-bold tracking-wider text-gray-300">{{ __('TikTok') }}</span>
        </a>
    </div>

    <!-- Mobile Menu script toggle -->
    <script>
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        if (btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }
    </script>
</body>

</html>