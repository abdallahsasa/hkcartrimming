<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin User (never overwrite an existing password, and require strong password from env)
        $adminEmail = env('ADMIN_EMAIL', 'admin@hkcartrimming.com.au');
        $adminPassword = env('ADMIN_PASSWORD');

        if (! User::where('email', $adminEmail)->exists()) {
            if (empty($adminPassword)) {
                if (app()->isProduction()) {
                    throw new \RuntimeException('ADMIN_PASSWORD must be set in .env before seeding in production.');
                }
                $adminPassword = Str::password(20);
                $this->command->warn("ADMIN_PASSWORD not set. Generated temporary local admin password for {$adminEmail}: {$adminPassword}");
            }

            $this->command->info('Seeding admin user...');
            User::create([
                'name' => 'HK Admin',
                'email' => $adminEmail,
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
            ]);
        }

        // 2. Seed Default Settings
        $this->command->info('Seeding system settings...');
        $settings = [
            ['key' => 'business_name', 'value' => 'HK Car Trimming', 'group' => 'General'],
            ['key' => 'tagline', 'value' => 'We Trim It. You Love It.', 'group' => 'General'],
            ['key' => 'tagline_ar', 'value' => 'نحن ننجدها. وأنت تعشقها.', 'group' => 'General'],
            ['key' => 'phone', 'value' => '0426 141 315', 'group' => 'Contact'],
            ['key' => 'whatsapp_number', 'value' => '0426 141 315', 'group' => 'Contact'],
            ['key' => 'email', 'value' => 'info@hkcartrimming.com.au', 'group' => 'Contact'],
            ['key' => 'address', 'value' => 'Victoria, Australia', 'group' => 'Contact'],
            ['key' => 'address_ar', 'value' => 'فيكتوريا، أستراليا', 'group' => 'Contact'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/hkcartrimming', 'group' => 'Socials'],
            ['key' => 'tiktok_url', 'value' => 'https://tiktok.com/@hkcartrimming', 'group' => 'Socials'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/hkcartrimming', 'group' => 'Socials'],
            ['key' => 'site_launched', 'value' => '0', 'group' => 'System'], // 0 = show coming soon lock
            ['key' => 'google_maps_embed_url', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1619902.7319043542!2d144.1704258327159!3d-37.27134575307374!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad464700d20038b%3A0x5045675218ce6e0!2sVictoria!5e0!3m2!1sen!2sau!4v1717531200000!5m2!1sen!2sau', 'group' => 'Google Integrations'],
            ['key' => 'meta_title', 'value' => 'HK Car Trimming | Premium Car Upholstery & Custom Trimming Victoria', 'group' => 'SEO'],
            ['key' => 'meta_title_ar', 'value' => 'إتش كيه لتنجيد السيارات | تنجيد سيارات فاخر وتعديل مقصورات مخصص في فيكتوريا', 'group' => 'SEO'],
            ['key' => 'meta_description', 'value' => 'Transforming vehicle interiors with premium materials and expert craftsmanship. Custom leather seats, roof linings, and steering wheels in Victoria, Australia.', 'group' => 'SEO'],
            ['key' => 'meta_description_ar', 'value' => 'تحويل مقصورات السيارات بمواد فاخرة وحرفية خبيرة. مقاعد جلدية مخصصة، وبطانات أسقف، ومقاود سيارات في فيكتوريا، أستراليا.', 'group' => 'SEO'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 3. Seed Default Services
        $this->command->info('Seeding services...');
        $servicesData = [
            [
                'title' => 'Car Seat Upholstery',
                'title_ar' => 'تنجيد مقاعد السيارة',
                'short_description' => 'Complete seat rebuilding, leather replacements, and foam bolstering fixes for maximum driving comfort.',
                'short_description_ar' => 'إعادة بناء المقاعد بالكامل، استبدال الجلد، وإصلاح حشوات الرغوة للحصول على أقصى درجات الراحة أثناء القيادة.',
                'description' => '<h2>Premium Car Seat Upholstery Restoration</h2><p>Your seats are the most crucial point of contact in your vehicle. We offer premium automotive-grade leather upholstery, Alcantara insertions, custom contrast double stitching, and internal support rebuilding. If your seats have torn leather, worn bolsters, or collapsed foam support, we restore them to look better than OEM factory standards.</p>',
                'description_ar' => '<h2>ترميم وتنجيد مقاعد السيارات الفاخرة</h2><p>تعتبر المقاعد هي نقطة الاتصال الأكثر أهمية في مركبتك. نحن نقدم تنجيداً جلدياً فاخراً مخصصاً للسيارات، وإدخالات ألكنتارا، وخياطة مزدوجة متباينة مخصصة، وإعادة بناء الدعم الداخلي للمقعد. إذا كانت مقاعدك تحتوي على جلد ممزق، أو دعامات تالفة، أو رغوة منهارة، فنحن نرممها لتبدو أفضل من معايير المصنع الأصلية.</p>',
                'sort_order' => 10,
                'image_url' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=600',
            ],
            [
                'title' => 'Custom Interior Trimming',
                'title_ar' => 'تنجيد داخلي مخصص',
                'short_description' => 'Bespoke customization of dashboards, center consoles, and interior panels using high-end leather hides.',
                'short_description_ar' => 'تخصيص متميز للوحات القيادة (التابلوه)، والكونسول الوسطي، والألواح الداخلية باستخدام جلود فاخرة.',
                'description' => '<h2>Complete Custom Cabin Trimming</h2><p>Upgrade the entire look and feel of your cabin. We trim dashboards, center consoles, pillars, glove boxes, and customized panels in original Italian Alcantara or premium Nappa leather. Our design consultations ensure we capture your exact vision, selecting custom patterns, perforations, and thread colors.</p>',
                'description_ar' => '<h2>تنجيد كامل ومخصص للمقصورة</h2><p>قم بترقية المظهر العام لمقصورتك وشعورها بالكامل. نحن ننجد لوحات القيادة، والكونسول الوسطي، والأعمدة، وصناديق القفازات، والألواح المخصصة باستخدام ألكنتارا إيطالي أصلي أو جلد النابا الفاخر. تضمن استشارات التصميم لدينا تجسيد رؤيتك الدقيقة، مع اختيار الأنماط المخصصة، والتثقيب، وألوان الخيوط.</p>',
                'sort_order' => 20,
                'image_url' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?q=80&w=600',
            ],
            [
                'title' => 'Steering Wheel Wrapping',
                'title_ar' => 'خياطة وتغليف عجلة القيادة',
                'short_description' => 'Hand-stitched Alcantara, perforated leather, and custom contrast stitch wraps for premium steering controls.',
                'short_description_ar' => 'أغطية مقاود مخيطة يدوياً من الألكنتارا، والجلد المثقب، وخيوط متباينة مخصصة لتحكم فاخر.',
                'description' => '<h2>Bespoke Hand-Stitched Steering Wheels</h2><p>Elevate your steering feel with a customized hand-stitched wheel cover. We strip existing worn steering wraps and re-trim them in genuine Nappa leather, perforated breathable leather, or soft sports Alcantara. Choose your center marker line, custom thickness padding, and tri-color M/AMG contrast stitching.</p>',
                'description_ar' => '<h2>عجلات قيادة مخيطة يدوياً حسب الطلب</h2><p>ارتقِ بشعور التوجيه لديك مع غطاء مقود مخيط يدوياً ومخصص. نقوم بنزع أغطية المقود البالية الحالية وإعادة تنجيدها بجلد النابا الطبيعي، أو الجلد المثقب القابل للتنفس، أو ألكنتارا الرياضي الناعم. اختر خط العلامة المركزية، والحشوة السميكة المخصصة، وخياطة التباين ثلاثية الألوان (M/AMG).</p>',
                'sort_order' => 30,
                'image_url' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?q=80&w=600',
            ],
            [
                'title' => 'Roof Lining Replacement',
                'title_ar' => 'استبدال بطانة السقف',
                'short_description' => 'Repair sagging headliners with matching factory fabrics, or upgrade to luxury black Alcantara/suede.',
                'short_description_ar' => 'إصلاح بطانات السقف المترهلة بأقمشة مطابقة للمصنع، أو ترقيتها إلى ألكنتارا/سويد أسود فاخر.',
                'description' => '<h2>Professional Roof Lining & Headliner Repair</h2><p>Sagging headliners are a common issue under the Australian sun. We offer complete replacement of roof lining fabrics, stripping the old foam backings, applying high-temperature adhesives, and wrapping the backing panel in factory-matched grey/black materials or premium suede/Alcantara for a sleek custom roof look.</p>',
                'description_ar' => '<h2>إصلاح احترافي لبطانة السقف المترهلة</h2><p>تعد بطانات السقف المترهلة مشكلة شائعة تحت أشعة الشمس الأسترالية. نحن نقدم استبدالاً كاملاً لأقمشة السقف، حيث نقوم بنزع البطانات الإسفنجية القديمة، واستخدام مواد لاصقة مقاومة للحرارة العالية، وتغليف اللوح الخلفي بمواد رمادية أو سوداء مطابقة للمصنع، أو شمواه وألكنتارا فاخر لمظهر سقف مخصص وأنيق.</p>',
                'sort_order' => 40,
                'image_url' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=600',
            ],
            [
                'title' => 'Door Panel Upholstery',
                'title_ar' => 'تنجيد ألواح الأبواب',
                'short_description' => 'Re-trimming door card insertions, armrests, and door storage pockets in premium materials.',
                'short_description_ar' => 'إعادة تنجيد حشوات ألواح الأبواب، ومساند الذراعين، وجيوب التخزين بمواد فاخرة.',
                'description' => '<h2>Luxury Door Card & Armrest Re-Trimming</h2><p>Worn, bubbling, or fabric-peeled door cards ruin your vehicle cabin feel. We repair and re-wrap door card inserts, storage bin linings, and center armrests. Using diamond stitching patterns or clean leather wraps, we match your seat theme perfectly.</p>',
                'description_ar' => '<h2>إعادة تنجيد ألواح الأبواب ومساند الذراعين الفاخرة</h2><p>تعمل ألواح الأبواب البالية أو التي تظهر بها فقاعات أو المقشرة على تشويه مظهر مقصورة سيارتك. نحن نصلح ونعيد تغليف حشوات ألواح الأبواب، وبطانات صناديق التخزين، ومساند الذراعين المركزية. باستخدام أنماط الخياطة الماسية أو الأغطية الجلدية النظيفة، نطابق تصميم مقاعدك تماماً.</p>',
                'sort_order' => 50,
                'image_url' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?q=80&w=600',
            ],
            [
                'title' => 'Leather Restoration',
                'title_ar' => 'ترميم وتجديد الجلد',
                'short_description' => 'Professional cleaning, conditioning, crack repair, and color dye matching for worn factory leather seats.',
                'short_description_ar' => 'تنظيف احترافي، وترطيب، وإصلاح التشققات، ومطابقة أصباغ الألوان لمقاعد الجلد البالية.',
                'description' => '<h2>Leather Seat Conditioning & Color Re-Dying</h2><p>Avoid expensive complete re-trims with our targeted leather restoration. We clean embedded oils, fix leather cracks/scuffs, and apply custom-mixed color dyes that match your exact interior shade, finishing with protective coatings to seal in the restoration.</p>',
                'description_ar' => '<h2>ترطيب المقاعد الجلدية وإعادة صباغة الألوان</h2><p>تجنب عمليات إعادة التنجيد الكاملة المكلفة من خلال خدمة ترميم الجلد المستهدفة لدينا. نقوم بتنظيف الزيوت المتغلغلة، وإصلاح تشققات وخدوش الجلد، وتطبيق أصباغ ألوان مختلطة مخصصة تطابق لون مقصورتك تماماً، مع التشطيب بطبقات واقية لإحكام عملية الترميم.</p>',
                'sort_order' => 60,
                'image_url' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?q=80&w=600',
            ],
            [
                'title' => 'Dash Mats',
                'title_ar' => 'سجاد لوحة القيادة (التابلوه)',
                'short_description' => 'Custom-fitting dashboard protection mats engineered to prevent UV cracking and minimize glare.',
                'short_description_ar' => 'سجاد حماية لوحة القيادة المصمم خصيصاً لمنع تشققات الأشعة فوق البنفسجية وتقليل الوهج.',
                'description' => '<h2>Custom-Fit UV Dashboard Protectors</h2><p>Protect your dashboard from severe UV cracking and minimize windshield reflections with our premium-grade custom dash mats. Designed to match your specific vehicle contours, air vents, and HUD projections.</p>',
                'description_ar' => '<h2>واقيات لوحة القيادة المخصصة ضد الأشعة فوق البنفسجية</h2><p>احمِ لوحة القيادة الخاصة بك من التشققات الناتجة عن الأشعة فوق البنفسجية الشديدة وقلل من انعكاسات الزجاج الأمامي باستخدام سجاد لوحة القيادة المخصص ذو الجودة العالية. مصمم ليناسب تماماً تضاريس سيارتك المحددة، وفتحات الهواء، وعروض الشاشة على الزجاج.</p>',
                'sort_order' => 70,
                'image_url' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=600',
            ],
            [
                'title' => 'Floor Mats',
                'title_ar' => 'سجاد الأرضية الفاخر',
                'short_description' => 'Custom double-stitched leather floor liners tailored to protect vehicle carpet in style.',
                'short_description_ar' => 'سجاد أرضية جلدي مخصص بخياطة مزدوجة ومصمم خصيصاً لحماية سجاد السيارة بأناقة.',
                'description' => '<h2>Luxury Custom Leather Floor Liners</h2><p>Bespoke floor protection designed to make a luxury statement. We construct custom floor mats in diamond-stitched leather, with heavy-duty backings, gold piping, and matching custom logos.</p>',
                'description_ar' => '<h2>سجاد أرضية جلدي فاخر ومخصص</h2><p>حماية أرضية مصممة حسب الطلب لتضفي لمسة من الفخامة. نقوم بتصنيع سجاد أرضية مخصص من الجلد ذو الخياطة الماسية، مع حواف متينة، وخطوط ذهبية، وشعارات مخصصة متطابقة.</p>',
                'sort_order' => 80,
                'image_url' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=600',
            ],
            [
                'title' => 'Carpet Replacement',
                'title_ar' => 'استبدال سجاد الأرضية بالكامل',
                'short_description' => 'Full floor carpet stripping and replacement with sound-insulated premium molded carpets.',
                'short_description_ar' => 'إزالة سجاد الأرضية القديم بالكامل واستبداله بسجاد مصبوب ممتاز وعازل للصوت.',
                'description' => '<h2>Full Interior Carpet Molded Replacements</h2><p>Restore the freshness of your cabin. We strip out stained, water-damaged, or worn car carpets and fit premium molded replacements, adding sound insulation layerings underneath for a quieter drive.</p>',
                'description_ar' => '<h2>استبدال كامل لسجاد المقصورة الداخلية المصبوب</h2><p>استعد نضارة مقصورتك. نقوم بإزالة سجاد السيارة الملطخ، أو التالف بسبب المياه، أو البالي، ونقوم بتركيب بدائل مصبوبة ممتازة، مع إضافة طبقات عزل الصوت بالأسفل لقيادة هادئة ومريحة.</p>',
                'sort_order' => 90,
                'image_url' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?q=80&w=600',
            ],
        ];

        $services = [];
        foreach ($servicesData as $item) {
            $service = Service::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                [
                    'title' => $item['title'],
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'title_ar' => $item['title_ar'],
                    'short_description_ar' => $item['short_description_ar'],
                    'description_ar' => $item['description_ar'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ]
            );

            // Attempt to seed image with fallback check
            try {
                if (!$service->hasMedia('service_featured')) {
                    $service->addMediaFromUrl($item['image_url'])
                        ->toMediaCollection('service_featured');
                }
            } catch (\Exception $e) {
                $this->command->warn("Could not download image for service {$service->title}: " . $e->getMessage());
            }

            $services[$service->slug] = $service;
        }

        // 4. Seed FAQs (General & Service-specific)
        $this->command->info('Seeding FAQs...');
        $faqs = [
            [
                'question' => 'How long does a roof lining replacement take?',
                'question_ar' => 'كم من الوقت يستغرق استبدال بطانة السقف؟',
                'answer' => 'Most standard roof lining replacements are completed within 3 to 5 hours. We offer a same-day turnaround so you can have your car back the same afternoon.',
                'answer_ar' => 'يتم إكمال معظم عمليات استبدال بطانة السقف القياسية في غضون ٣ إلى ٥ ساعات. نحن نقدم خدمة التسليم في نفس اليوم حتى تتمكن من استعادة سيارتك في نفس الظهر.',
                'service_id' => $services['roof-lining-replacement']->id ?? null,
                'sort_order' => 1
            ],
            [
                'question' => 'What type of leather do you use for car seats?',
                'question_ar' => 'ما نوع الجلد الذي تستخدمونه لمقاعد السيارات؟',
                'answer' => 'We source automotive-grade Italian leather hides, including Nappa leather, which are specifically treated to resist UV cracking, color fading, and wear under extreme heat conditions.',
                'answer_ar' => 'نحن نستورد جلوداً إيطالية فاخرة مخصصة للسيارات، بما في ذلك جلد النابا، وهي معالجة خصيصاً لمقاومة تشققات الأشعة فوق البنفسجية، وبهتان الألوان، والتآكل تحت ظروف الحرارة الشديدة.',
                'service_id' => $services['car-seat-upholstery']->id ?? null,
                'sort_order' => 1
            ],
            [
                'question' => 'Do you offer mobile upholstery services?',
                'question_ar' => 'هل تقدمون خدمات تنجيد متنقلة؟',
                'answer' => 'Yes! We offer mobile services for specific localized repairs, including roof lining sagging fixes and seat bolster repairs. For complete re-trims, we require work to be done at our workshop for precision tooling.',
                'answer_ar' => 'نعم! نحن نقدم خدمات متنقلة لإصلاحات محلية محددة، بما في ذلك إصلاح ترهل بطانة السقف وإصلاح دعامات المقاعد. بالنسبة لإعادة التنجيد الكاملة، نطلب القيام بالعمل في ورشتنا لضمان دقة الأدوات.',
                'service_id' => null,
                'sort_order' => 1
            ],
            [
                'question' => 'Can you wrap steering wheels without removing them?',
                'question_ar' => 'هل يمكنكم تغليف مقود السيارة دون إزالته؟',
                'answer' => 'We always remove steering wheels safely to perform re-wrapping. This ensures that the leather fits securely under trim pieces and steering buttons for a clean finish.',
                'answer_ar' => 'نحن نقوم دائماً بإزالة عجلات القيادة بأمان لإجراء عملية التغليف. يضمن ذلك ملاءمة الجلد بشكل آمن تحت قطع الديكور وأزرار المقود للحصول على تشطيب نظيف.',
                'service_id' => $services['steering-wheel-wrapping']->id ?? null,
                'sort_order' => 1
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }

        // 5. Seed Testimonials
        $this->command->info('Seeding testimonials...');
        $testimonials = [
            [
                'customer_name' => 'John D.',
                'vehicle' => 'BMW E46 M3',
                'rating' => 5,
                'review' => 'Absolutely wowed by the steering wheel wrap. The Alcantara wrap feels amazing and the tri-color stitching is perfect. Highly recommend HK Car Trimming!',
                'review_ar' => 'أنا منبهر تماماً بتغليف مقود السيارة. ملمس الألكنتارا رائع والخياطة ثلاثية الألوان مثالية. أنصح بشدة بـ إتش كيه لتنجيد السيارات!',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'customer_name' => 'Sarah M.',
                'vehicle' => 'Toyota LandCruiser',
                'rating' => 5,
                'review' => 'HK Car Trimming replaced my saggy roof lining. Done in under 4 hours, matches the original interior color perfectly, and came with a warranty. Very professional.',
                'review_ar' => 'قامت شركة إتش كيه باستبدال بطانة السقف المترهلة لسيارتي. تم العمل في أقل من ٤ ساعات، وبألوان متطابقة تماماً مع المقصورة الأصلية، وجاء العمل مع ضمان. محترفون للغاية.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'customer_name' => 'Michael R.',
                'vehicle' => 'Mercedes C-Class',
                'rating' => 5,
                'review' => 'Restored my worn leather driver seat bolster. I cannot even tell where the damage originally was. Unbelievable craftsmanship!',
                'review_ar' => 'تم ترميم دعامة مقعد السائق الجلدية المهترئة. لا يمكنني حتى معرفة مكان التلف الأصلي. حرفية لا تصدق!',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $t) {
            $testimonial = Testimonial::create($t);
            try {
                // Seed a random customer avatar placeholder
                $testimonial->addMediaFromUrl('https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=150')
                    ->toMediaCollection('testimonial_image');
            } catch (\Exception $e) {
                // Ignore download failure
            }
        }

        // 6. Seed Projects
        $this->command->info('Seeding projects...');
        $projects = [
            [
                'title' => 'BMW E46 M3 Custom Alcantara Re-Trim',
                'title_ar' => 'تعديل مقود بي إم دبليو إم ٣ إي ٤٦ بالكامل بالألكنتارا',
                'service_id' => $services['steering-wheel-wrapping']->id ?? null,
                'vehicle_brand' => 'BMW',
                'vehicle_model' => 'M3 (E46)',
                'vehicle_year' => 2004,
                'location' => 'Doncaster, VIC',
                'problem_description' => 'Original leather steering wheel was extremely worn, faded, and slippery.',
                'problem_description_ar' => 'كان مقود السيارة الجلدي الأصلي مهترئاً للغاية، وباهتاً، ومزلقاً.',
                'work_completed' => '<p>Safely removed steering wheel, stripped worn factory leather, added padding for extra thickness, and wrapped wheel in premium sports Alcantara with signature M tri-color stitching. Reinstalled steering controls.</p>',
                'work_completed_ar' => '<p>تمت إزالة عجلة القيادة بأمان، ونزع الجلد الأصلي المهترئ، وإضافة حشوة لمزيد من السماكة، وتغليف العجلة بألكنتارا الرياضي الفاخر مع خياطة M ثلاثية الألوان المميزة. تم إعادة تركيب أزرار التحكم.</p>',
                'materials_used' => 'Genuine Italian Alcantara, tri-color polyester stitch thread, high-temp adhesive.',
                'materials_used_ar' => 'ألكنتارا إيطالي أصلي، خيط بوليستر ثلاثي الألوان، لاصق مقاوم للحرارة العالية.',
                'result_summary' => 'OEM look restored with thicker grip profile and premium hand-stitching. The client was absolutely thrilled.',
                'result_summary_ar' => 'تمت استعادة مظهر المصنع الأصلي مع قبضة أكثر سمكاً وخياطة يدوية فاخرة. كان العميل سعيداً للغاية.',
                'completion_date' => now()->subDays(10),
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Ford Ranger Sagging Headliner Replacement',
                'title_ar' => 'استبدال بطانة السقف المترهلة لسيارة فورد رينجر',
                'service_id' => $services['roof-lining-replacement']->id ?? null,
                'vehicle_brand' => 'Ford',
                'vehicle_model' => 'Ranger',
                'vehicle_year' => 2016,
                'location' => 'Geelong, VIC',
                'problem_description' => 'Roof lining fabric had completely sagged down, blocking driver rear visibility.',
                'problem_description_ar' => 'كان قماش بطانة السقف قد ترهل تماماً للأسفل، مما حجب الرؤية الخلفية للسائق.',
                'work_completed' => '<p>Stripped old sagging roof lining fabric, cleaned old crumbling foam backing, applied industrial heat-resistant adhesive, and wrapped backing board in factory-matched black mesh fabric. Fixed surrounding trim pillars.</p>',
                'work_completed_ar' => '<p>تم نزع قماش بطانة السقف المترهل القديم، وتنظيف الإسفنج التالف المتفتت، واستخدام لاصق صناعي مقاوم للحرارة العالية، وتغليف اللوح الخلفي بقماش شبكي أسود مطابق للمصنع. تم تثبيت أعمدة الديكور المحيطة.</p>',
                'materials_used' => 'Factory black headliner fabric, high-temp contact adhesive.',
                'materials_used_ar' => 'قماش بطانة سقف أسود مطابق للمصنع، لاصق ملامسة مقاوم للحرارة العالية.',
                'result_summary' => 'Sagging roof lining completely replaced. Fresh cabin feel and full rear visibility restored.',
                'result_summary_ar' => 'تم استبدال بطانة السقف المترهلة بالكامل. تمت استعادة شعور المقصورة النظيف والرؤية الخلفية الكاملة.',
                'completion_date' => now()->subDays(5),
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($projects as $proj) {
            $project = Project::updateOrCreate(
                ['slug' => Str::slug($proj['title'])],
                $proj
            );

            // Seed before/after images
            try {
                if (!$project->hasMedia('project_before')) {
                    $project->addMediaFromUrl('https://images.unsplash.com/photo-1617814076367-b759c7d7e738?q=80&w=600')
                        ->toMediaCollection('project_before');
                }
                if (!$project->hasMedia('project_after')) {
                    $project->addMediaFromUrl('https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=600')
                        ->toMediaCollection('project_after');
                }
            } catch (\Exception $e) {
                $this->command->warn("Could not download before/after images for project {$project->title}: " . $e->getMessage());
            }
        }

        // 7. Seed Blog Posts
        $this->command->info('Seeding blog posts...');
        $blogPosts = [
            [
                'title' => 'How to Clean and Maintain Premium Leather Car Seats',
                'title_ar' => 'كيفية تنظيف وصيانة مقاعد السيارة الجلدية الفاخرة',
                'excerpt' => 'Learn the best products, tools, and steps to keep your vehicle\'s leather seats looking and feeling brand new under the sun.',
                'excerpt_ar' => 'تعلم أفضل المنتجات والأدوات والخطوات للحفاظ على مقاعد سيارتك الجلدية لتبدو وكأنها جديدة تمامًا تحت أشعة الشمس.',
                'content' => '<h2>The Golden Rules of Leather Care</h2><p>Leather seats require regular maintenance to prevent cracking and discoloration. Here are the main steps:</p><ol><li><strong>Vacuum thoroughly:</strong> Remove debris from seams and folds to prevent scratching during cleaning.</li><li><strong>Use a dedicated leather cleaner:</strong> Gently scrub with a soft-bristled brush.</li><li><strong>Condition:</strong> Apply a high-quality leather conditioner with UV protection to restore moisture.</li></ol>',
                'content_ar' => '<h2>القواعد الذهبية للعناية بالجلد</h2><p>تتطلب المقاعد الجلدية صيانة منتظمة لمنع التشققات وتغير اللون. إليك الخطوات الرئيسية:</p><ol><li><strong>التنظيف بالمكنسة الكهربائية:</strong> أزل الأتربة والأوساخ من الخياطة والثنايا لمنع الخدوش أثناء التنظيف.</li><li><strong>منظف جلد مخصص:</strong> افرك السطح بلطف باستخدام فرشاة ناعمة الشعيرات.</li><li><strong>ترطيب الجلد:</strong> ضع مرطباً ممتازاً للجلد يحتوي على واقٍ من الأشعة فوق البنفسجية لاستعادة الرطوبة.</li></ol>',
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'image_url' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=800',
            ],
            [
                'title' => 'Alcantara vs Leather: Which is Better for Your Steering Wheel?',
                'title_ar' => 'الألكنتارا مقابل الجلد: أيهما أفضل لمقود سيارتك؟',
                'excerpt' => 'A detailed comparison of Alcantara and premium Nappa leather for custom steering wheel re-wraps, evaluating grip, durability, and aesthetics.',
                'excerpt_ar' => 'مقارنة مفصلة بين الألكنتارا وجلد النابا الفاخر لتغليف مقود السيارة، مع تقييم قوة القبضة، المتانة، والمظهر الجمالي.',
                'content' => '<h2>Choosing the Perfect Material</h2><p>Alcantara offers unmatched sportiness and a high-grip profile, making it a favorite for race-inspired builds. However, it absorbs oils from your hands and requires regular cleaning. Leather offers classical luxury, outstanding durability, and is much easier to wipe clean.</p>',
                'content_ar' => '<h2>اختيار المادة المثالية للمقود</h2><p>توفر الألكنتارا طابعاً رياضياً لا مثيل له مع قبضة ممتازة، مما يجعلها الخيار المفضل للمقود المستوحى من السباقات. ومع ذلك، فهي تمتص الزيوت من اليدين وتتطلب تنظيفاً منتظماً. في المقابل، يوفر الجلد فخامة كلاسيكية، ومتانة فائقة، وهو أسهل بكثير في التنظيف بالمسح.</p>',
                'is_published' => true,
                'published_at' => now()->subDay(),
                'image_url' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?q=80&w=800',
            ],
            [
                'title' => 'Prevent Sagging: How to Protect Your Roof Lining from the Sun',
                'title_ar' => 'تجنب الترهل: كيفية حماية بطانة سقف سيارتك من الشمس',
                'excerpt' => 'Discover the primary causes of sagging headliners and professional tricks to extend the lifespan of your roof lining under the Australian sun.',
                'excerpt_ar' => 'اكتشف الأسباب الرئيسية لترهل بطانة السقف والحيل الاحترافية لإطالة عمر بطانة سقف سيارتك تحت أشعة الشمس الأسترالية الحارقة.',
                'content' => '<h2>Why Headliners Sag</h2><p>Under severe heat, the foam backing of the headliner fabric degrades and crumbles, separating from the roof board. To prevent this, park in the shade, use high-quality windshield sunshades, and maintain proper cabin ventilation.</p>',
                'content_ar' => '<h2>لماذا تترهل بطانة السقف</h2><p>تحت درجات الحرارة المرتفعة، تتحلل الرغوة الخلفية لبطانة السقف وتتفتت، مما يؤدي إلى انفصال القماش عن لوح السقف. لتجنب ذلك، احرص على ركن السيارة في الظل، واستخدام واقيات الشمس عالية الجودة للزجاج الأمامي، والحفاظ على تهوية جيدة للمقصورة.</p>',
                'is_published' => true,
                'published_at' => now(),
                'image_url' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=800',
            ],
        ];

        foreach ($blogPosts as $postData) {
            $post = Post::updateOrCreate(
                ['slug' => Str::slug($postData['title'])],
                [
                    'title' => $postData['title'],
                    'title_ar' => $postData['title_ar'],
                    'excerpt' => $postData['excerpt'],
                    'excerpt_ar' => $postData['excerpt_ar'],
                    'content' => $postData['content'],
                    'content_ar' => $postData['content_ar'],
                    'is_published' => $postData['is_published'],
                    'published_at' => $postData['published_at'],
                ]
            );

            try {
                if (!$post->hasMedia('post_featured')) {
                    $post->addMediaFromUrl($postData['image_url'])
                        ->toMediaCollection('post_featured');
                }
            } catch (\Exception $e) {
                $this->command->warn("Could not download cover image for post {$post->title}: " . $e->getMessage());
            }
        }

        $this->command->info('Database seeding completed successfully!');
    }
}
