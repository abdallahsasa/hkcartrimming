<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon | HK Car Trimming | Premium Car Upholstery Victoria</title>
    <meta name="description" content="Premium Car Upholstery & Custom Trimming in Victoria, Australia. We Trim It. You Love It. Our website is coming soon. Call us now on 0422 279 416.">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-luxury-bg text-gray-100 flex flex-col justify-between min-h-screen leather-overlay relative overflow-hidden">
    
    <!-- Top Branding / Admin Link -->
    <header class="p-6 max-w-7xl mx-auto w-full flex justify-between items-center z-10">
        <div class="flex items-center space-x-2">
            <span class="text-3xl font-serif font-bold tracking-wider gold-text-gradient gold-glow">HK</span>
            <span class="text-xs font-semibold tracking-widest text-gray-300 uppercase">CAR TRIMMING</span>
        </div>
        <div>
            <!-- Admin Lock Button -->
            <a href="/admin/login" class="text-gray-400 hover:text-gold-500 text-sm transition-colors duration-300" title="Admin Login">
                <i class="fa-solid fa-lock text-sm mr-1"></i> Staff Portal
            </a>
        </div>
    </header>

    <!-- Main Hero -->
    <div class="flex-grow flex items-center justify-center p-4 z-10 relative">
        <!-- Glow backing -->
        <div class="absolute w-96 h-96 bg-gold-500/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-2xl text-center space-y-8 px-4">
            <div class="space-y-4">
                <span class="text-xs uppercase tracking-[0.25em] font-semibold text-gold-500 gold-glow">Coming Soon</span>
                <h1 class="text-4xl sm:text-6xl font-serif font-bold tracking-tight text-white leading-tight">
                    Crafting <span class="gold-text-gradient">Premium</span> Car Interiors
                </h1>
                <p class="text-gray-400 text-base sm:text-lg max-w-lg mx-auto">
                    We are currently building our digital showroom. In the meantime, our workshop is **fully active** and taking custom trim bookings.
                </p>
            </div>

            <!-- Big Call CTA -->
            <div class="p-8 bg-luxury-card border border-luxury-border rounded-xl gold-border-glow transition-all duration-500 max-w-md mx-auto space-y-6">
                <span class="text-xs uppercase tracking-widest text-luxury-muted font-bold block">Need a Quote? Contact Us Directly</span>
                <div class="space-y-4">
                    <!-- Call -->
                    <a href="tel:{{ str_replace(' ', '', \App\Models\Setting::get('phone', '0422 279 416')) }}" 
                       class="flex items-center justify-center space-x-3 w-full gold-gradient text-luxury-bg font-bold py-3.5 px-6 rounded-lg transition-transform hover:scale-[1.02] shadow-lg">
                        <i class="fa-solid fa-phone text-lg"></i>
                        <span>Call: {{ \App\Models\Setting::get('phone', '0422 279 416') }}</span>
                    </a>
                    
                    <!-- WhatsApp -->
                    <a href="https://wa.me/{{ str_replace(' ', '', \App\Models\Setting::get('whatsapp_number', '0422279416')) }}" 
                       target="_blank"
                       class="flex items-center justify-center space-x-3 w-full bg-[#25D366] hover:bg-[#20ba59] text-white font-bold py-3.5 px-6 rounded-lg transition-transform hover:scale-[1.02] shadow-lg">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                        <span>WhatsApp Message</span>
                    </a>
                </div>
            </div>

            <!-- Business Details -->
            <div class="flex flex-col sm:flex-row justify-center items-center gap-6 sm:gap-12 text-sm text-luxury-muted pt-4">
                <div>
                    <i class="fa-solid fa-location-dot text-gold-500 mr-2"></i> {{ \App\Models\Setting::get('address', 'Victoria, Australia') }}
                </div>
                <div>
                    <i class="fa-brands fa-instagram text-gold-500 mr-2"></i> 
                    <a href="{{ \App\Models\Setting::get('instagram_url', 'https://instagram.com/hkcartrimming') }}" target="_blank" class="hover:text-gold-500 underline transition-colors">
                        &#64;hkcartrimming
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="p-6 text-center text-xs text-luxury-muted z-10">
        <p>&copy; {{ date('Y') }} HK Car Trimming. {{ \App\Models\Setting::get('tagline', 'We Trim It. You Love It.') }}</p>
    </footer>

</body>
</html>
