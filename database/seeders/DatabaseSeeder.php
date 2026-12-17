<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminPermissionSeeder::class,
        ]);

        $this->seedUsers();
        $this->seedSettings();
        $this->seedCategoriesAndProducts();
        $this->seedBanners();
        $this->seedTestimonials();
        $this->seedFaqs();
        $this->seedPages();

        $this->call([
            HomepageSectionSeeder::class,
            ShippingMethodSeeder::class,
        ]);
    }

    private function seedRolesAndPermissions(): void
    {
        $modules = [
            'products' => ['view', 'create', 'edit', 'delete'],
            'categories' => ['view', 'create', 'edit', 'delete'],
            'orders' => ['view', 'create', 'edit', 'delete'],
            'customers' => ['view', 'edit'],
            'reports' => ['view'],
            'settings' => ['manage'],
            'users' => ['manage'],
            'roles' => ['manage'],
            'testimonials' => ['view', 'create', 'edit', 'delete'],
            'faqs' => ['view', 'create', 'edit', 'delete'],
            'activity_logs' => ['view'],
        ];

        $allPermissions = [];
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $name = $module . '.' . $action;
                $allPermissions[] = Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            }
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $manager = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);
        $staff = Role::firstOrCreate(['name' => 'Staff', 'guard_name' => 'web']);

        $superAdmin->syncPermissions(Permission::all());
        $admin->syncPermissions(Permission::all());
        $manager->syncPermissions(Permission::whereIn('name', [
            'products.view','products.create','products.edit',
            'categories.view','categories.create','categories.edit',
            'orders.view','orders.edit',
            'customers.view','reports.view',
            'testimonials.view','testimonials.create','testimonials.edit',
            'faqs.view','faqs.create','faqs.edit',
            'activity_logs.view',
        ])->get());
        $staff->syncPermissions(Permission::whereIn('name', [
            'products.view','categories.view','orders.view','customers.view','testimonials.view','faqs.view',
        ])->get());
    }

    private function seedUsers(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@ikmengal.com'],
            ['name' => 'IK MENGAL Admin', 'password' => Hash::make('password'), 'is_admin' => true]
        );
        $admin->assignRole('Super Admin');
    }

    private function seedSettings(): void
    {
        $settings = [
            'brand_name' => 'IK MENGAL',
            'brand_tagline' => 'Traditional Handmade Crafts',
            'tagline' => 'Traditional Handmade Crafts',
            'meta_description' => 'IK MENGAL offers premium traditional handmade crafts from Balochistan — Balochi cushions, dastarkhwan, riliyan, handmade pillows, bags, and more. Crafted with heritage, made to last.',
            'announcement_text' => 'Handcrafted with heritage • Free shipping on orders over PKR 15,000 across Pakistan',
            'phone' => '+92 300 1234567',
            'email' => 'hello@ikmengal.com',
            'address' => 'Quetta, Balochistan, Pakistan',
            'whatsapp_url' => 'https://wa.me/923001234567',
            'instagram_url' => 'https://instagram.com/ikmengal',
            'facebook_url' => 'https://facebook.com/ikmengal',
            'tiktok_url' => '',
            'footer_about' => 'Celebrating the heritage of Balochistan through handcrafted textiles, made with patience, skill, and soul. Each piece carries a story of tradition passed through generations.',
            'free_shipping_threshold' => '15000',
            'flat_shipping_rate' => '500',
            'currency' => 'PKR',
            'hero_heading' => 'Where Heritage Meets Handcraft',
            'hero_subheading' => 'Discover timeless Balochi textiles, hand-stitched by artisans who carry generations of tradition in every thread.',
            'color_ivory' => '#F5EFE5',
            'color_terracotta' => '#8C593C',
            'color_forest' => '#35483B',
            'color_gold' => '#B58A53',
            'color_brown' => '#302720',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }
    }

    private function seedCategoriesAndProducts(): void
    {
        $categories = [
            ['name' => 'Balochi Cushions', 'slug' => 'balochi-cushions', 'description' => 'Hand-embroidered cushions that bring the warmth and geometry of Balochi heritage into your home.', 'image' => 'https://images.unsplash.com/photo-1616046229478-9901c5536a45?q=80&w=1200&auto=format&fit=crop', 'is_featured' => true, 'sort_order' => 1],
            ['name' => 'Dastarkhwan', 'slug' => 'dastarkhwan', 'description' => 'Traditional spread cloths crafted for gathering, hospitality, and shared meals.', 'image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1200&auto=format&fit=crop', 'is_featured' => true, 'sort_order' => 2],
            ['name' => 'Riliyan', 'slug' => 'riliyan', 'description' => 'Iconic Balochi quilts, stitched by hand with stories woven into every pattern.', 'image' => 'https://images.unsplash.com/photo-1522758971460-1d21eed7dc1d?q=80&w=1200&auto=format&fit=crop', 'is_featured' => true, 'sort_order' => 3],
            ['name' => 'Handmade Pillows', 'slug' => 'handmade-pillows', 'description' => 'Soft, textured pillows finished with traditional embroidery and natural fabrics.', 'image' => 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?q=80&w=1200&auto=format&fit=crop', 'is_featured' => true, 'sort_order' => 4],
            ['name' => 'Traditional Bags', 'slug' => 'traditional-bags', 'description' => 'Handcrafted bags that carry culture with elegance and everyday utility.', 'image' => 'https://images.unsplash.com/photo-1594223274512-ad4803739b7c?q=80&w=1200&auto=format&fit=crop', 'is_featured' => false, 'sort_order' => 5],
        ];

        foreach ($categories as $cat) {
            $category = Category::updateOrCreate(['slug' => $cat['slug']], $cat);

            $products = $this->productsFor($category->slug);
            foreach ($products as $p) {
                $images = $p['images'];
                unset($p['images']);
                $product = Product::updateOrCreate(['slug' => $p['slug']], array_merge($p, ['category_id' => $category->id]));
                foreach ($images as $i => $img) {
                    ProductImage::updateOrCreate(
                        ['product_id' => $product->id, 'image_path' => $img],
                        ['alt_text' => $product->name, 'is_primary' => $i === 0, 'sort_order' => $i]
                    );
                }
            }
        }
    }

    private function productsFor(string $slug): array
    {
        $catalog = [
            'balochi-cushions' => [
                ['name' => 'Saffron Heritage Cushion', 'slug' => 'saffron-heritage-cushion', 'sku' => 'IKM-CU-001', 'short_description' => 'A warm, hand-embroidered cushion inspired by Balochi desert hues.', 'description' => "Hand-stitched by skilled artisans, the Saffron Heritage Cushion brings the warmth of Balochistan into your living space. Each geometric motif is embroidered using traditional techniques passed down through generations.\n\nThe cover is crafted from durable cotton with rich threadwork that feels both timeless and refined. Perfect for layering on a sofa, daybed, or reading corner.", 'price' => 4500, 'compare_at_price' => 5200, 'stock' => 12, 'is_featured' => true, 'is_new' => true, 'material' => 'Cotton with hand embroidery', 'dimensions' => '18 x 18 inches', 'care_instructions' => 'Spot clean or gentle hand wash. Dry in shade.', 'images' => [
                    'https://images.unsplash.com/photo-1579656381226-5fc0f0100c3b?q=80&w=1200&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1616046229478-9901c5536a45?q=80&w=1200&auto=format&fit=crop',
                ]],
                ['name' => 'Desert Geometry Cushion', 'slug' => 'desert-geometry-cushion', 'sku' => 'IKM-CU-002', 'short_description' => 'Bold geometric embroidery with an earthy, grounded palette.', 'description' => "The Desert Geometry Cushion celebrates the iconic patterns of Balochi needlework. Its balanced composition and earthy tones make it a versatile accent for both modern and traditional interiors.\n\nEvery piece is handmade, so subtle variations in stitching are a mark of authentic craft.", 'price' => 4200, 'compare_at_price' => null, 'stock' => 18, 'is_featured' => true, 'is_new' => false, 'material' => 'Cotton blend, embroidered front', 'dimensions' => '16 x 16 inches', 'care_instructions' => 'Dry clean recommended.', 'images' => [
                    'https://images.unsplash.com/photo-1618220179428-22790b461013?q=80&w=1200&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=1200&auto=format&fit=crop',
                ]],
            ],
            'dastarkhwan' => [
                ['name' => 'Gathering Dastarkhwan', 'slug' => 'gathering-dastarkhwan', 'sku' => 'IKM-DS-001', 'short_description' => 'A traditional spread cloth made for generous, beautiful gatherings.', 'description' => "The Gathering Dastarkhwan is designed for the heart of the home — where meals become memories. Handcrafted with traditional motifs, it brings cultural warmth to everyday dining and special occasions alike.\n\nDurable, beautiful, and rooted in Balochi hospitality.", 'price' => 8500, 'compare_at_price' => 9500, 'stock' => 8, 'is_featured' => true, 'is_new' => true, 'material' => 'Woven cotton with embroidered borders', 'dimensions' => '6 x 4 feet', 'care_instructions' => 'Gentle machine wash cold. Do not bleach.', 'images' => [
                    'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1200&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?q=80&w=1200&auto=format&fit=crop',
                ]],
                ['name' => 'Heritage Table Spread', 'slug' => 'heritage-table-spread', 'sku' => 'IKM-DS-002', 'short_description' => 'A richly patterned dastarkhwan with artisanal border detail.', 'description' => "Woven for families who value tradition, this dastarkhwan features detailed border work and a soft, grounded texture. It lays beautifully and holds up to daily use while keeping its handcrafted character.", 'price' => 7800, 'compare_at_price' => null, 'stock' => 10, 'is_featured' => false, 'is_new' => false, 'material' => 'Cotton', 'dimensions' => '5 x 3.5 feet', 'care_instructions' => 'Hand wash recommended.', 'images' => [
                    'https://images.unsplash.com/photo-1484101403633-562f891dc89a?q=80&w=1200&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1505691938895-1758d7feb511?q=80&w=1200&auto=format&fit=crop',
                ]],
            ],
            'riliyan' => [
                ['name' => 'Noor Rilli Quilt', 'slug' => 'noor-rilli-quilt', 'sku' => 'IKM-RL-001', 'short_description' => 'A statement rilli with intricate patchwork and soulful color.', 'description' => "Noor Rilli is a celebration of Balochi patchwork tradition. Each panel is carefully assembled and stitched by hand, creating a one-of-a-kind textile with depth, warmth, and story.\n\nUse it as a bed throw, wall accent, or heirloom piece.", 'price' => 18500, 'compare_at_price' => 21000, 'stock' => 5, 'is_featured' => true, 'is_new' => true, 'material' => 'Cotton patchwork, hand-stitched', 'dimensions' => '7 x 5 feet', 'care_instructions' => 'Dry clean only to preserve handwork.', 'images' => [
                    'https://images.unsplash.com/photo-1522758971460-1d21eed7dc1d?q=80&w=1200&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1513694203232-719a280e022f?q=80&w=1200&auto=format&fit=crop',
                ]],
                ['name' => 'Desert Bloom Rilli', 'slug' => 'desert-bloom-rilli', 'sku' => 'IKM-RL-002', 'short_description' => 'Soft earth tones and traditional geometry in a handmade quilt.', 'description' => "Desert Bloom Rilli brings quiet luxury to any room. The patternwork reflects generations of Balochi craft, while the palette feels calm and contemporary.", 'price' => 16500, 'compare_at_price' => null, 'stock' => 6, 'is_featured' => false, 'is_new' => false, 'material' => 'Cotton', 'dimensions' => '6.5 x 4.5 feet', 'care_instructions' => 'Gentle hand wash in cold water.', 'images' => [
                    'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1200&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1616047006789-b7af5afb8c20?q=80&w=1200&auto=format&fit=crop',
                ]],
            ],
            'handmade-pillows' => [
                ['name' => 'Nomad Stitch Pillow', 'slug' => 'nomad-stitch-pillow', 'sku' => 'IKM-PL-001', 'short_description' => 'A tactile pillow with hand-done stitch detail and natural texture.', 'description' => "The Nomad Stitch Pillow is made for slow living. Its textured fabric and hand-finished details add warmth without shouting, making it an easy companion for neutral or earthy interiors.", 'price' => 3800, 'compare_at_price' => null, 'stock' => 20, 'is_featured' => true, 'is_new' => false, 'material' => 'Cotton-linen blend', 'dimensions' => '14 x 20 inches', 'care_instructions' => 'Spot clean.', 'images' => [
                    'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?q=80&w=1200&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1579656381226-5fc0f0100c3b?q=80&w=1200&auto=format&fit=crop',
                ]],
            ],
            'traditional-bags' => [
                ['name' => 'Artisan Carry Bag', 'slug' => 'artisan-carry-bag', 'sku' => 'IKM-BG-001', 'short_description' => 'A handcrafted everyday bag with traditional embroidery.', 'description' => "Carry a piece of heritage. The Artisan Carry Bag combines practical shape with hand-embroidered Balochi detail, making it ideal for daily use or thoughtful gifting.", 'price' => 5500, 'compare_at_price' => 6200, 'stock' => 14, 'is_featured' => true, 'is_new' => true, 'material' => 'Cotton canvas with embroidery', 'dimensions' => '15 x 14 inches', 'care_instructions' => 'Spot clean with mild soap.', 'images' => [
                    'https://images.unsplash.com/photo-1594223274512-ad4803739b7c?q=80&w=1200&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?q=80&w=1200&auto=format&fit=crop',
                ]],
            ],
        ];

        return $catalog[$slug] ?? [];
    }

    private function seedBanners(): void
    {
        $banners = [
            ['title' => 'Where Heritage Meets Handcraft', 'subtitle' => 'The IK MENGAL Collection', 'description' => 'Discover timeless Balochi textiles, hand-stitched by artisans who carry generations of tradition in every thread.', 'button_text' => 'Shop the Collection', 'button_link' => '/shop', 'image' => 'https://images.unsplash.com/photo-1616046229478-9901c5536a45?q=80&w=1800&auto=format&fit=crop', 'placement' => 'home_hero', 'sort_order' => 1, 'is_active' => true],
            ['title' => 'Crafted by Hand, Made to Last', 'subtitle' => 'Authentic Balochi Craft', 'description' => 'From riliyan to cushions, every piece is made slowly, carefully, and with purpose.', 'button_text' => 'Explore Categories', 'button_link' => '/shop', 'image' => 'https://images.unsplash.com/photo-1522758971460-1d21eed7dc1d?q=80&w=1800&auto=format&fit=crop', 'placement' => 'home_hero', 'sort_order' => 2, 'is_active' => true],
        ];
        foreach ($banners as $b) { Banner::updateOrCreate(['title' => $b['title'], 'placement' => $b['placement']], $b); }

        $insta = [
            ['title' => 'Instagram 1', 'image' => 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?q=80&w=900&auto=format&fit=crop', 'placement' => 'instagram', 'sort_order' => 1],
            ['title' => 'Instagram 2', 'image' => 'https://images.unsplash.com/photo-1579656381226-5fc0f0100c3b?q=80&w=900&auto=format&fit=crop', 'placement' => 'instagram', 'sort_order' => 2],
            ['title' => 'Instagram 3', 'image' => 'https://images.unsplash.com/photo-1594223274512-ad4803739b7c?q=80&w=900&auto=format&fit=crop', 'placement' => 'instagram', 'sort_order' => 3],
            ['title' => 'Instagram 4', 'image' => 'https://images.unsplash.com/photo-1618220179428-22790b461013?q=80&w=900&auto=format&fit=crop', 'placement' => 'instagram', 'sort_order' => 4],
            ['title' => 'Instagram 5', 'image' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?q=80&w=900&auto=format&fit=crop', 'placement' => 'instagram', 'sort_order' => 5],
            ['title' => 'Instagram 6', 'image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=900&auto=format&fit=crop', 'placement' => 'instagram', 'sort_order' => 6],
        ];
        foreach ($insta as $b) { Banner::updateOrCreate(['title' => $b['title'], 'placement' => $b['placement']], array_merge(['is_active' => true, 'subtitle' => null, 'description' => null, 'button_text' => null, 'button_link' => null], $b)); }
    }

    private function seedTestimonials(): void
    {
        $items = [
            ['name' => 'Ayesha Khan', 'location' => 'Lahore', 'quote' => 'The cushion I received is even more beautiful in person. You can feel the care and tradition in every stitch.', 'rating' => 5, 'sort_order' => 1],
            ['name' => 'Sara Ahmed', 'location' => 'Karachi', 'quote' => 'IK MENGAL brings real heritage into modern homes. The quality and packaging were exceptional.', 'rating' => 5, 'sort_order' => 2],
            ['name' => 'Mariam Baloch', 'location' => 'Quetta', 'quote' => 'Finally a brand that honors Balochi craft with elegance. The rilli I ordered is a treasure.', 'rating' => 5, 'sort_order' => 3],
        ];
        foreach ($items as $t) { Testimonial::updateOrCreate(['name' => $t['name'], 'quote' => $t['quote']], $t + ['is_active' => true]); }
    }

    private function seedFaqs(): void
    {
        $faqs = [
            ['question' => 'Are your products handmade?', 'answer' => 'Yes. Every IK MENGAL piece is handmade by skilled artisans using traditional techniques. Small variations in color or stitching are natural and part of the beauty of authentic craft.', 'sort_order' => 1],
            ['question' => 'Do you ship across Pakistan?', 'answer' => 'Yes, we deliver across Pakistan. Shipping costs and delivery times are shown at checkout. Orders over PKR 15,000 qualify for free shipping.', 'sort_order' => 2],
            ['question' => 'How long does delivery take?', 'answer' => 'Most orders are delivered within 3–7 business days depending on your location. You will receive order updates after placing your order.', 'sort_order' => 3],
            ['question' => 'Can I place a custom order?', 'answer' => 'We welcome custom inquiries. Please contact us with your requirements and we will guide you on availability, timelines, and pricing.', 'sort_order' => 4],
            ['question' => 'How do I care for handmade textiles?', 'answer' => 'We recommend gentle hand washing or dry cleaning depending on the product. Specific care instructions are listed on each product page.', 'sort_order' => 5],
        ];
        foreach ($faqs as $f) { Faq::updateOrCreate(['question' => $f['question']], $f + ['is_active' => true]); }
    }

    private function seedPages(): void
    {
        $pages = [
            ['slug' => 'about-our-brand', 'title' => 'Our Brand', 'excerpt' => 'IK MENGAL is a celebration of Balochi heritage, handmade with patience and pride.', 'hero_image' => 'https://images.unsplash.com/photo-1616046229478-9901c5536a45?q=80&w=1800&auto=format&fit=crop', 'content' => "<p>IK MENGAL was born from a deep respect for the living craft traditions of Balochistan. We work with artisans whose hands carry generations of knowledge — the kind of knowledge that cannot be rushed, copied, or replaced.</p><p>Every cushion, rilli, dastarkhwan, and handmade piece in our collection is created with intention. We believe in preserving heritage while shaping it for the modern home: warm, elegant, and meaningful.</p><p>Our mission is simple — to honor the makers, celebrate culture, and bring authentic handmade beauty into everyday life.</p>"],
            ['slug' => 'our-craftsmanship', 'title' => 'Our Craftsmanship', 'excerpt' => 'Every piece tells a story of patience, skill, and tradition.', 'hero_image' => 'https://images.unsplash.com/photo-1522758971460-1d21eed7dc1d?q=80&w=1800&auto=format&fit=crop', 'content' => "<p>Craftsmanship at IK MENGAL begins with respect — for materials, for time, and for the people behind the work. Our artisans use traditional Balochi techniques, from hand embroidery to patchwork, to create textiles that feel personal and enduring.</p><p>We choose textures and colors that reflect the land: earth, spice, clay, forest, and sun. The result is a collection that feels rooted and refined.</p><p>No two handmade pieces are exactly alike. Those small differences are not flaws — they are signatures of the human hand.</p>"],
            ['slug' => 'shipping-policy', 'title' => 'Shipping Policy', 'excerpt' => 'Clear, simple delivery information for your peace of mind.', 'hero_image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?q=80&w=1800&auto=format&fit=crop', 'content' => "<p>We ship across Pakistan. Orders are typically processed within 1–3 business days.</p><p><strong>Delivery time:</strong> 3–7 business days after dispatch, depending on your city and courier availability.</p><p><strong>Shipping cost:</strong> A flat shipping rate applies to most orders. Orders over PKR 15,000 qualify for free shipping.</p><p><strong>Order tracking:</strong> Once your order is placed, you can track it using your order number on our Track Order page.</p>"],
            ['slug' => 'return-policy', 'title' => 'Return Policy', 'excerpt' => 'We want you to love what you receive.', 'hero_image' => 'https://images.unsplash.com/photo-1616047006789-b7af5afb8c20?q=80&w=1800&auto=format&fit=crop', 'content' => "<p>If there is an issue with your order, please contact us within 7 days of delivery.</p><p><strong>Eligible returns:</strong> Items that arrive damaged or incorrect may be eligible for return or replacement.</p><p><strong>Non-returnable:</strong> Due to the handmade nature of our products, minor variations in color, texture, or stitching are not considered defects.</p><p>To start a return, contact us with your order number and photos of the issue.</p>"],
            ['slug' => 'privacy-policy', 'title' => 'Privacy Policy', 'excerpt' => 'Your information is handled with care.', 'hero_image' => 'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?q=80&w=1800&auto=format&fit=crop', 'content' => "<p>IK MENGAL respects your privacy. We collect information you provide when placing an order, contacting us, or subscribing to our newsletter (such as name, email, phone, and address).</p><p>We use this information to process orders, respond to inquiries, and improve your experience. We do not sell your personal information.</p><p>If you have questions about your data, please contact us at hello@ikmengal.com.</p>"],
            ['slug' => 'contact-us', 'title' => 'Contact Us', 'excerpt' => 'We would love to hear from you.', 'hero_image' => 'https://images.unsplash.com/photo-1484101403633-562f891dc89a?q=80&w=1800&auto=format&fit=crop', 'content' => "<p>For orders, custom requests, or general inquiries, reach out and our team will respond as soon as possible.</p>"],
            ['slug' => 'faqs', 'title' => 'Frequently Asked Questions', 'excerpt' => 'Answers to common questions about our handmade products and orders.', 'hero_image' => 'https://images.unsplash.com/photo-1618220179428-22790b461013?q=80&w=1800&auto=format&fit=crop', 'content' => "<p>Find answers to common questions below. If you need more help, we're happy to assist.</p>"],
        ];
        foreach ($pages as $p) { Page::updateOrCreate(['slug' => $p['slug']], $p + ['is_active' => true]); }
    }
}
