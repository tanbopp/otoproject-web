<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function products()
    {
        $categories = [
            [
                'slug' => 'kenyamanan',
                'title' => 'Kenyamanan',
                'subtitle' => 'Uncompromising Comfort',
                'description' => 'Tingkatkan kualitas perjalanan Anda dengan aksesoris yang mengutamakan ergonomi dan kemewahan interior.',
                'image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=1200&q=80',
                'features' => ['Ergonomic Design', 'Premium Materials', 'Perfect Fit', 'Otorack & Cicido'],
            ],
            [
                'slug' => 'keamanan',
                'title' => 'Keamanan',
                'subtitle' => 'Advanced Safety',
                'description' => 'Lindungi kendaraan dan penumpang Anda dengan teknologi keamanan terkini dan aksesoris darurat dari Otoproject.',
                'image' => 'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?w=1200&q=80',
                'features' => ['Dashcam DVR', 'TPMS Monitoring', 'Emergency Kits', 'High Reliability'],
            ],
            [
                'slug' => 'estetika',
                'title' => 'Estetika',
                'subtitle' => 'Refined Aesthetics',
                'description' => 'Ekspresikan gaya Anda dengan aksesoris eksterior yang memberikan kesan sporty, elegan, dan berkelas.',
                'image' => 'https://images.unsplash.com/photo-1614162692292-7ac56d7f7f1e?w=1200&q=80',
                'features' => ['Hussar Bodykit', 'Spoiler & Carbon', 'LED Lighting', 'Sporty Finish'],
            ],
        ];

        return view('pages.products', compact('categories'));
    }

    public function productDetail($slug)
    {
        $products = [
            'kenyamanan' => [
                'title' => 'Koleksi Kenyamanan',
                'subtitle' => 'Luxury & Ergonomics Redefined',
                'hero_image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=1200&q=80',
                'description' => 'Koleksi kenyamanan Otoproject menghadirkan produk premium seperti Console Box, Karpet 7D, dan Cicido Lumbar Support yang dirancang untuk mendukung postur berkendara maksimal.',
                'items' => [
                    ['name' => 'Otorack Console Box Pro', 'price' => 'Rp 1.250.000', 'image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=400&q=80', 'badge' => 'Best Seller'],
                    ['name' => 'Maxmat 7D Luxeliner', 'price' => 'Rp 2.850.000', 'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=400&q=80', 'badge' => 'Premium'],
                    ['name' => 'Cicido Lumbar Support', 'price' => 'Rp 850.000', 'image' => 'https://images.unsplash.com/photo-1583267746897-2cf415887172?w=400&q=80', 'badge' => 'Ergonomic'],
                    ['name' => 'Oto-Rest Headrest Monitor', 'price' => 'Rp 3.500.000', 'image' => 'https://images.unsplash.com/photo-1563720223185-11003d516905?w=400&q=80', 'badge' => 'Exclusive'],
                ],
            ],
            'keamanan' => [
                'title' => 'Koleksi Keamanan',
                'subtitle' => 'Guardian of Your Journey',
                'hero_image' => 'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?w=1200&q=80',
                'description' => 'Keamanan adalah prioritas utama. Dari DVR Dashcam hingga TPMS, Otoproject menyediakan solusi keamanan pintar untuk ketenangan pikiran Anda saat berkendara.',
                'items' => [
                    ['name' => 'Oto-Drive DVR Dashcam 4K', 'price' => 'Rp 2.150.000', 'image' => 'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?w=400&q=80', 'badge' => 'Smart Tech'],
                    ['name' => 'TPMS Smart Sensor', 'price' => 'Rp 1.450.000', 'image' => 'https://images.unsplash.com/photo-1590362891175-4309a909618b?w=400&q=80', 'badge' => 'Safety'],
                    ['name' => 'Otoproject Jump Starter', 'price' => 'Rp 1.750.000', 'image' => 'https://images.unsplash.com/photo-1562629824-1d7162635293?w=400&q=80', 'badge' => 'Emergency'],
                    ['name' => 'Window Breaker LED', 'price' => 'Rp 350.000', 'image' => 'https://images.unsplash.com/photo-1534073828943-f801091bb18c?w=400&q=80', 'badge' => 'Essential'],
                ],
            ],
            'estetika' => [
                'title' => 'Koleksi Estetika',
                'subtitle' => 'Elevate Your Presence',
                'hero_image' => 'https://images.unsplash.com/photo-1614162692292-7ac56d7f7f1e?w=1200&q=80',
                'description' => 'Tunjukkan karakter kendaraan Anda dengan koleksi estetika Otoproject. Bodykit Hussar Design dan aksesoris eksterior lainnya memberikan tampilan yang lebih agresif dan elegan.',
                'items' => [
                    ['name' => 'Hussar Design Bodykit V23', 'price' => 'Rp 12.500.000', 'image' => 'https://images.unsplash.com/photo-1614162692292-7ac56d7f7f1e?w=400&q=80', 'badge' => 'Hussar'],
                    ['name' => 'Otorack Roof Box Series', 'price' => 'Rp 6.850.000', 'image' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=400&q=80', 'badge' => 'Adventure'],
                    ['name' => 'Carbon Fiber Mirror Cover', 'price' => 'Rp 1.150.000', 'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=400&q=80', 'badge' => 'Premium'],
                    ['name' => 'LED Door Sill Plate', 'price' => 'Rp 950.000', 'image' => 'https://images.unsplash.com/photo-1583267746897-2cf415887172?w=400&q=80', 'badge' => 'Styling'],
                ],
            ],
        ];

        $product = $products[$slug] ?? abort(404);

        return view('pages.product-detail', compact('product', 'slug'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function garage()
    {
        $locations = [
            [
                'name'  => 'Otoproject Garage Cengkareng (Pusat)',
                'addr'  => 'Sedayu Square, Jakarta Barat',
                'city'  => 'Jakarta Barat',
                'lat'   => -6.125787,
                'lng'   => 106.729414,
                'type'  => 'garage',
                'image' => 'https://dotyumzonirqv.cloudfront.net/publish/wp-content/uploads/2023/01/0x0-Sales_07.jpg',
            ],
            [
                'name'  => 'Otoproject Garage Bintaro',
                'addr'  => 'Ruko Emerald Avenue 2, Bintaro',
                'city'  => 'Tangerang Selatan',
                'lat'   => -6.275063,
                'lng'   => 106.703483,
                'type'  => 'garage',
                'image' => 'https://finance-commerce.com/files/2024/02/Just-Sold-Tesla-875x463.jpg',
            ],
            [
                'name'  => 'Otoproject Garage Cibubur',
                'addr'  => 'Kota Wisata, Cibubur',
                'city'  => 'Bekasi',
                'lat'   => -6.352302,
                'lng'   => 106.963672,
                'type'  => 'garage',
                'image' => 'https://img2.beritasatu.com/cache/beritasatu/480x310-3/2023/11/1700929456-1200x720.webp',
            ],
            [
                'name'  => 'Otoproject Garage Bekasi',
                'addr'  => 'Grand Kota Bintang, Bekasi',
                'city'  => 'Bekasi',
                'lat'   => -6.246481,
                'lng'   => 106.957248,
                'type'  => 'garage',
                'image' => 'https://cloudfront-us-east-1.images.arcpublishing.com/crain/VNVIVWGQIZD3VAZH67TRUGZ45U.jpg',
            ],
            [
                'name'  => 'Otoproject Garage Bandung',
                'addr'  => 'Jl. Soekarno-Hatta, Bandung',
                'city'  => 'Bandung',
                'lat'   => -6.949059,
                'lng'   => 107.628111,
                'type'  => 'garage',
                'image' => 'https://images.wsj.net/im-11273839?width=700&height=466',
            ],
            [
                'name'  => 'Otoproject Garage Surabaya',
                'addr'  => 'Ruko Darmo Galeria, Surabaya',
                'city'  => 'Surabaya',
                'lat'   => -7.292402,
                'lng'   => 112.724311,
                'type'  => 'garage',
                'image' => 'https://image.cnbcfm.com/api/v1/image/108120375-1742834320862-gettyimages-2206119824-l1052097_ah6co3jd.jpeg?v=1757326656&w=1920&h=1080',
            ],
        ];

        return view('pages.garage', compact('locations'));
    }

    public function homeService()
    {
        return view('pages.home-service');
    }

    public function productsUniversal()
    {
        $items = [
            [
                'name'  => 'Maxmat 7D Universal Floor Mat',
                'price' => 'Rp 1.250.000',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&q=80',
                'badge' => 'Best Seller',
                'desc'  => 'Karpet premium 7D anti-slip yang muat di semua jenis kendaraan.',
            ],
            [
                'name'  => 'Cicido Lumbar Support',
                'price' => 'Rp 850.000',
                'image' => 'https://images.unsplash.com/photo-1583267746897-2cf415887172?w=800&q=80',
                'badge' => 'Ergonomic',
                'desc'  => 'Sandaran punggung ergonomis untuk kenyamanan perjalanan jauh.',
            ],
            [
                'name'  => 'Oto-Drive DVR Dashcam 4K',
                'price' => 'Rp 2.150.000',
                'image' => 'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?w=800&q=80',
                'badge' => 'Smart Tech',
                'desc'  => 'Dashcam 4K dengan night vision, cocok untuk semua kendaraan.',
            ],
            [
                'name'  => 'TPMS Smart Sensor',
                'price' => 'Rp 1.450.000',
                'image' => 'https://images.unsplash.com/photo-1590362891175-4309a909618b?w=800&q=80',
                'badge' => 'Safety',
                'desc'  => 'Monitoring tekanan ban secara real-time, universal valve.',
            ],
            [
                'name'  => 'Otorack Console Box Pro',
                'price' => 'Rp 1.350.000',
                'image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=800&q=80',
                'badge' => 'Comfort',
                'desc'  => 'Console box multifungsi dengan arm rest dan storage compartment.',
            ],
            [
                'name'  => 'Window Breaker Emergency Kit',
                'price' => 'Rp 350.000',
                'image' => 'https://images.unsplash.com/photo-1562629824-1d7162635293?w=800&q=80',
                'badge' => 'Essential',
                'desc'  => 'Kit darurat: pemecah kaca dan pemotong sabuk pengaman.',
            ],
        ];

        return view('pages.products-universal', compact('items'));
    }

    public function productsCustomFit()
    {
        $brands = [
            [
                'name'  => 'Toyota',
                'models' => ['Avanza', 'Innova', 'Fortuner', 'Raize', 'Veloz', 'Rush'],
                'image' => 'https://images.unsplash.com/photo-1617469767053-d3b523a0b982?w=800&q=80',
            ],
            [
                'name'  => 'Honda',
                'models' => ['Brio', 'Jazz', 'HR-V', 'CR-V', 'Civic', 'WR-V'],
                'image' => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800&q=80',
            ],
            [
                'name'  => 'Mitsubishi',
                'models' => ['Pajero Sport', 'Xpander', 'Eclipse Cross', 'Outlander'],
                'image' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&q=80',
            ],
            [
                'name'  => 'Daihatsu',
                'models' => ['Terios', 'Xenia', 'Rocky', 'Sigra'],
                'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&q=80',
            ],
            [
                'name'  => 'Suzuki',
                'models' => ['Ertiga', 'XL7', 'Ignis', 'Baleno'],
                'image' => 'https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?w=800&q=80',
            ],
            [
                'name'  => 'Hyundai',
                'models' => ['Creta', 'Stargazer', 'Santa Fe', 'Tucson'],
                'image' => 'https://images.unsplash.com/photo-1614162692292-7ac56d7f7f1e?w=800&q=80',
            ],
        ];

        $featuredItems = [
            [
                'name'  => 'Maxmat 7D Custom Fit — Toyota Avanza',
                'price' => 'Rp 1.850.000',
                'image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=800&q=80',
                'badge' => 'Perfect Fit',
            ],
            [
                'name'  => 'Otorack Console Box — Honda HR-V',
                'price' => 'Rp 1.650.000',
                'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800&q=80',
                'badge' => 'Custom',
            ],
            [
                'name'  => 'Hussar Bodykit — Mitsubishi Xpander',
                'price' => 'Rp 14.500.000',
                'image' => 'https://images.unsplash.com/photo-1614162692292-7ac56d7f7f1e?w=800&q=80',
                'badge' => 'OEM Fit',
            ],
            [
                'name'  => 'Custom Door Sill Plate — Toyota Innova',
                'price' => 'Rp 1.200.000',
                'image' => 'https://images.unsplash.com/photo-1583267746897-2cf415887172?w=800&q=80',
                'badge' => 'Exclusive',
            ],
        ];

        return view('pages.products-custom-fit', compact('brands', 'featuredItems'));
    }
}
