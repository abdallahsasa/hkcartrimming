@extends('layouts.app')

@section('meta_title', 'About Our Premium Car Upholstery Workshop | HK Car Trimming')
@section('meta_description', 'Learn about HK Car Trimming, Victoria\'s luxury auto upholstery specialists. Discover our dedication to genuine leather restoration, Alcantara steering wheels, and roof lining replacements.')

@section('content')
    <!-- Header Page Banner -->
    <section class="py-16 bg-luxury-card border-b border-luxury-border relative text-center">
        <div class="absolute inset-0 bg-gradient-to-r from-gold-500/5 via-transparent to-gold-500/5 pointer-events-none">
        </div>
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
                <div
                    class="w-full h-96 bg-gray-900 border border-luxury-border rounded-lg overflow-hidden shadow-2xl relative">
                    <img src="{{ asset('images/about.jpeg') }}" alt="HK Car Trimming craft workspace"
                        class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-6">
                        <div class="space-y-1">
                            <span class="text-gold-500 text-xs uppercase tracking-wider font-semibold">Expert
                                Trimming</span>
                            <h3 class="text-white font-serif font-bold text-xl">Crafted to Perfection</h3>
                        </div>
                    </div>
                </div>

                <!-- About Text -->
                <div class="space-y-6">
                    <span
                        class="text-gold-500 text-xs uppercase tracking-widest font-bold">{{ __('Uncompromising Quality') }}</span>
                    <h2 class="text-3xl sm:text-4xl font-serif font-bold text-white">{{ __('We Trim It. You Love It.') }}
                    </h2>
                    <div class="space-y-4 text-sm text-gray-300 leading-relaxed">
                        @if(app()->getLocale() === 'ar')
                            <p>
                                في <strong>إتش كيه لتنجيد السيارات (HK Car Trimming)</strong>، نمتلك خبرة تمتد لأكثر من 10 سنوات
                                في مجال تنجيد وتعديل مقصورات السيارات. نحن متخصصون في تقديم خدمات عالية الجودة لترميم وإصلاح
                                وتخصيص الأجزاء الداخلية لجميع أنواع المركبات، بما في ذلك السيارات، والدراجات النارية، والقوارب،
                                والشاحنات الصغيرة والكبيرة، والمركبات الترفيهية.
                            </p>
                            <p>
                                تغطي خدماتنا كل جوانب مقصورة المركبة، بما في ذلك المقاعد، وبطانات السقف، وتنجيد الأبواب، ولوحات
                                القيادة (التابلوه)، والسجاد، والكونسول الوسطي، والألواح الداخلية. سواء كنت بحاجة إلى إصلاح بسيط
                                أو تحول كامل للمقصورة، فإن فريقنا الماهر يقدم عملاً احترافياً مع اهتمام فائق بالتفاصيل.
                            </p>
                            <p>
                                نحن نعمل مع مجموعة واسعة من المواد الفاخرة، بما في ذلك الجلد الطبيعي، والفينيل، والقماش،
                                والمخمل، والألكنتارا. بدءاً من إصلاح المقاعد التالفة أو المهترئة إلى استبدال حشوات الرغوة
                                التالفة وترميم الأجزاء الداخلية للمركبة، نقدم حلولاً مخصصة تناسب احتياجات كل عميل.
                            </p>
                            <p>
                                كما نتميز في التنجيد المخصص، حيث نبتكر تصاميم فريدة بناءً على رغبات عملائنا. سواء كنت ترغب في
                                تطريز مخصص، أو ألوان فريدة، أو شعارات مطرزة، أو مواد ممتازة، أو تصميم داخلي مفصل بالكامل، يمكننا
                                تحويل رؤيتك إلى واقع ملموس.
                            </p>
                            <p>
                                هل تبحث عن ترقية لبطانة السقف؟ يمكننا استبدال وتخصيص بطانات الأسقف بمجموعة متنوعة من الألوان
                                والمواد، بما في ذلك تشطيبات الألكنتارا الفاخرة، مما يمنح مركبتك مظهراً عصرياً وفخماً.
                            </p>
                            <p>
                                في <strong>إتش كيه لتنجيد السيارات</strong>، نحن ملتزمون بالجودة، والمهارة الحرفية، ورضا
                                العملاء. وبغض النظر عن حجم المشروع، فإننا نفخر بتقديم نتائج متينة واحترافية تعزز راحة مركبتك
                                وأناقتها وقيمتها.
                            </p>
                        @else
                            <p>
                                At <strong>HK Car Trimming</strong>, we bring over 10 years of experience in automotive
                                upholstery and interior trimming. We specialise in high-quality interior restoration, repairs,
                                and customisation for all types of vehicles, including cars, motorcycles, boats, vans, trucks,
                                and recreational vehicles.
                            </p>
                            <p>
                                Our services cover every aspect of vehicle interiors, including seats, roof linings, door trims,
                                dashboards, carpets, centre consoles, and interior panels. Whether you need a minor repair or a
                                complete interior transformation, our skilled team delivers professional workmanship and
                                attention to detail.
                            </p>
                            <p>
                                We work with a wide range of materials, including leather, vinyl, fabric, suede, and Alcantara.
                                From repairing worn or damaged seats to replacing foam cushions and restoring vehicle interiors,
                                we provide tailored solutions to suit each customer’s needs.
                            </p>
                            <p>
                                We also specialise in custom upholstery, creating unique designs based on our customers’
                                preferences. Whether you want custom stitching, personalised colours, embroidered logos, premium
                                materials, or a completely bespoke interior, we can bring your vision to life.
                            </p>
                            <p>
                                Looking to upgrade your roof lining? We can replace and customise roof linings in a variety of
                                colours and materials, including premium Alcantara finishes, giving your vehicle a modern and
                                luxurious appearance.
                            </p>
                            <p>
                                At <strong>HK Car Trimming</strong>, we are committed to quality, craftsmanship, and customer
                                satisfaction. No matter the size of the project, we take pride in delivering durable,
                                professional results that enhance the comfort, style, and value of your vehicle.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 bg-luxury-card border-t border-b border-luxury-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="text-gold-500 text-xs font-bold uppercase tracking-widest">{{ __('Our Blueprint') }}</span>
                <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white">{{ __('Our Crafting Philosophy') }}</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg space-y-4 shadow">
                    <div class="w-12 h-12 rounded bg-gold-500/10 flex items-center justify-center text-gold-500 text-xl">
                        <i class="fa-solid fa-circle-notch"></i>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-white">{{ __('Meticulous Precision') }}</h3>
                    <p class="text-sm text-luxury-muted leading-relaxed">
                        {{ __('Every seam is aligned, and every stitch is tensioned perfectly by hand. We match OEM stitching patterns or build custom designs to exact client specifications.') }}
                    </p>
                </div>

                <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg space-y-4 shadow">
                    <div class="w-12 h-12 rounded bg-gold-500/10 flex items-center justify-center text-gold-500 text-xl">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-white">{{ __('Premium Materials Only') }}</h3>
                    <p class="text-sm text-luxury-muted leading-relaxed">
                        {{ __('We refuse to use cheap synthetic coverings. We source genuine, certified leather hides, original Alcantara materials, and top-tier foam paddings.') }}
                    </p>
                </div>

                <div class="p-8 bg-luxury-bg border border-luxury-border rounded-lg space-y-4 shadow">
                    <div class="w-12 h-12 rounded bg-gold-500/10 flex items-center justify-center text-gold-500 text-xl">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-white">{{ __('Convenient Timelines') }}</h3>
                    <p class="text-sm text-luxury-muted leading-relaxed">
                        {{ __('We understand your time is valuable. We optimize workflows to return cars as quickly as possible without ever compromising the quality of the finish.') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to action block -->
    <section class="py-24 bg-luxury-bg text-center">
        <div class="max-w-4xl mx-auto px-4 space-y-6">
            <h2 class="text-2xl sm:text-4xl font-serif font-bold text-white">
                {{ __('Experience the HK Car Trimming Difference') }}</h2>
            <p class="text-luxury-muted text-sm sm:text-base max-w-xl mx-auto">
                {{ __('Ready to upgrade your driving workspace? Speak with our head trimming expert today and explore options for your vehicle.') }}
            </p>
            <div class="flex justify-center pt-2">
                <a href="{{ route('contact') }}"
                    class="gold-gradient text-luxury-bg font-bold py-3.5 px-8 rounded border border-gold-500 shadow-lg text-center hover:opacity-90 transform transition hover:scale-105 duration-300">
                    <i class="fa-solid fa-paper-plane mr-2"></i>{{ __('Contact Us For a Quote') }}
                </a>
            </div>
        </div>
    </section>
@endsection