<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create technology-focused categories
        $catLaptops = Category::create(['name' => 'Laptops', 'description' => 'High-performance laptops for work, gaming, and creative professionals.']);
        $catDesktops = Category::create(['name' => 'Desktops', 'description' => 'Powerful desktop computers and workstations for demanding tasks.']);
        $catTablets = Category::create(['name' => 'Tablets', 'description' => 'Portable touchscreen tablets for productivity and entertainment.']);
        $catMonitors = Category::create(['name' => 'Monitors', 'description' => 'High-resolution displays and monitors for work and gaming.']);
        $catAccessories = Category::create(['name' => 'Accessories', 'description' => 'Essential peripherals and accessories to complete your setup.']);
        $catComponents = Category::create(['name' => 'Components', 'description' => 'PC hardware components for building and upgrading your system.']);

        $products = [

            // ========= Laptops (8 products) =========
            [
                'name' => 'MacBook Pro 16" M3 Max',
                'description' => 'Apple M3 Max chip with 16-core CPU and 40-core GPU. 48GB unified memory, 1TB SSD. Liquid Retina XDR display. Space Black. Ultimate performance for professionals.',
                'price' => 3499.99,
                'stock' => 10,
                'category_id' => $catLaptops->id,
                'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600',
            ],
            [
                'name' => 'MacBook Air 15" M3',
                'description' => 'Apple M3 chip, 16GB unified memory, 512GB SSD. 15.3-inch Liquid Retina display. Midnight finish. Thin, fanless design with all-day battery life.',
                'price' => 1499.99,
                'stock' => 25,
                'category_id' => $catLaptops->id,
                'image' => 'https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?w=600',
            ],
            [
                'name' => 'Dell XPS 15',
                'description' => 'Intel Core i9-13900H, 32GB DDR5 RAM, 1TB NVMe SSD. NVIDIA GeForce RTX 4070. 15.6" OLED 3.5K touch display. Premium ultrabook for creators.',
                'price' => 2199.99,
                'stock' => 15,
                'category_id' => $catLaptops->id,
                'image' => 'https://images.unsplash.com/photo-1611078489935-0cb964de46d6?w=600',
            ],
            [
                'name' => 'Lenovo ThinkPad X1 Carbon Gen 11',
                'description' => 'Intel Core i7-1365U, 16GB RAM, 512GB SSD. 14" 2.8K OLED display. Ultralight at 1.12kg. Military-grade durability, perfect for business.',
                'price' => 1899.99,
                'stock' => 12,
                'category_id' => $catLaptops->id,
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600',
            ],
            [
                'name' => 'ASUS ROG Zephyrus G14',
                'description' => 'AMD Ryzen 9 7940HS, 32GB RAM, 1TB SSD. NVIDIA RTX 4060. 14" QHD 165Hz display. Compact gaming laptop with exceptional performance.',
                'price' => 1799.99,
                'stock' => 18,
                'category_id' => $catLaptops->id,
                'image' => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=600',
            ],
            [
                'name' => 'Microsoft Surface Laptop 5',
                'description' => 'Intel Core i7-1265U, 16GB RAM, 512GB SSD. 13.5" PixelSense touchscreen. Elegant design with Alcantara palm rest. Great for everyday productivity.',
                'price' => 1299.99,
                'stock' => 20,
                'category_id' => $catLaptops->id,
                'image' => 'https://images.unsplash.com/photo-1629131726692-1accd0c53ce0?w=600',
            ],
            [
                'name' => 'Razer Blade 16',
                'description' => 'Intel Core i9-13950HX, 32GB DDR5, 1TB SSD. NVIDIA RTX 4080. 16" Mini-LED 4K 120Hz. CNC aluminum chassis. Ultimate gaming laptop.',
                'price' => 2899.99,
                'stock' => 7,
                'category_id' => $catLaptops->id,
                'image' => 'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?w=600',
            ],
            [
                'name' => 'HP Spectre x360 14',
                'description' => 'Intel Core i7-1360P, 16GB RAM, 1TB SSD. 14" 2.8K OLED touch display. 360-degree hinge. Premium 2-in-1 convertible with stunning design.',
                'price' => 1599.99,
                'stock' => 16,
                'category_id' => $catLaptops->id,
                'image' => 'https://images.unsplash.com/photo-1544731612-de7f96afe55f?w=600',
            ],

            // ========= Desktops (6 products) =========
            [
                'name' => 'Apple Mac Mini M2 Pro',
                'description' => 'Apple M2 Pro chip with 12-core CPU and 19-core GPU. 32GB unified memory, 512GB SSD. Compact powerhouse for creative workflows.',
                'price' => 1599.99,
                'stock' => 14,
                'category_id' => $catDesktops->id,
                'image' => 'https://images.unsplash.com/photo-1631721859274-4d3922aa5c49?w=600',
            ],
            [
                'name' => 'Apple Mac Studio M2 Ultra',
                'description' => 'Apple M2 Ultra with 24-core CPU, 76-core GPU. 64GB unified memory, 1TB SSD. Extreme performance for video editing, 3D rendering, and AI.',
                'price' => 3999.99,
                'stock' => 5,
                'category_id' => $catDesktops->id,
                'image' => 'https://images.unsplash.com/photo-1631721859274-4d3922aa5c49?w=600',
            ],
            [
                'name' => 'Custom Gaming PC - Ryzen 7 + RTX 4070',
                'description' => 'AMD Ryzen 7 7800X3D, 32GB DDR5, 2TB NVMe SSD, NVIDIA RTX 4070 12GB. Liquid cooling, RGB fans. Handles 4K gaming with ease.',
                'price' => 2499.99,
                'stock' => 8,
                'category_id' => $catDesktops->id,
                'image' => 'https://images.unsplash.com/photo-1587831990711-23ca6441447b?w=600',
            ],
            [
                'name' => 'Dell OptiPlex 7000 Tower',
                'description' => 'Intel Core i7-13700, 16GB DDR5, 512GB SSD. Intel UHD Graphics. Reliable business desktop with enterprise-grade security features.',
                'price' => 1099.99,
                'stock' => 22,
                'category_id' => $catDesktops->id,
                'image' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?w=600',
            ],
            [
                'name' => 'HP Envy All-in-One 32"',
                'description' => 'Intel Core i7-13700T, 16GB RAM, 1TB SSD. 32" 4K touch display. Built-in 4K webcam with auto-framing. Perfect for home office.',
                'price' => 1799.99,
                'stock' => 11,
                'category_id' => $catDesktops->id,
                'image' => 'https://images.unsplash.com/photo-1629425733761-caae3b5f2e50?w=600',
            ],
            [
                'name' => 'Alienware Aurora R16',
                'description' => 'Intel Core i9-13900KF, 64GB DDR5, 2TB SSD + 2TB HDD. NVIDIA RTX 4090. Liquid cooling, Legendary 2.0 design. Ultimate gaming desktop.',
                'price' => 4299.99,
                'stock' => 4,
                'category_id' => $catDesktops->id,
                'image' => 'https://images.unsplash.com/photo-1603487742131-4160ec999306?w=600',
            ],

            // ========= Tablets (4 products) =========
            [
                'name' => 'Apple iPad Pro 12.9" M2',
                'description' => 'Apple M2 chip, 256GB storage, 12.9" Liquid Retina XDR display. Supports Apple Pencil Pro and Magic Keyboard. Ultimate creative tablet.',
                'price' => 1299.99,
                'stock' => 20,
                'category_id' => $catTablets->id,
                'image' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=600',
            ],
            [
                'name' => 'Samsung Galaxy Tab S9 Ultra',
                'description' => 'Snapdragon 8 Gen 2, 16GB RAM, 512GB storage. 14.6" Dynamic AMOLED 120Hz display. Includes S Pen. Premium Android tablet.',
                'price' => 1199.99,
                'stock' => 15,
                'category_id' => $catTablets->id,
                'image' => 'https://images.unsplash.com/photo-1561154464-82e9adf32764?w=600',
            ],
            [
                'name' => 'Microsoft Surface Pro 10',
                'description' => 'Intel Core Ultra 7, 16GB RAM, 512GB SSD. 13" PixelSense Flow 120Hz display. Detachable keyboard. The ultimate Windows tablet for productivity.',
                'price' => 1599.99,
                'stock' => 13,
                'category_id' => $catTablets->id,
                'image' => 'https://images.unsplash.com/photo-1624705002806-5d72df19c3ad?w=600',
            ],
            [
                'name' => 'iPad Air 11" M2',
                'description' => 'Apple M2 chip, 128GB storage, 11" Liquid Retina display. Touch ID. USB-C. Great for students and professionals on a budget.',
                'price' => 699.99,
                'stock' => 28,
                'category_id' => $catTablets->id,
                'image' => 'https://images.unsplash.com/photo-1587033411391-5d9e51cce126?w=600',
            ],

            // ========= Monitors (5 products) =========
            [
                'name' => 'Apple Studio Display 27"',
                'description' => '27" 5K Retina display with 600 nits brightness. 12MP Ultra Wide camera with Center Stage. Six-speaker sound system with Spatial Audio.',
                'price' => 1599.99,
                'stock' => 10,
                'category_id' => $catMonitors->id,
                'image' => 'https://images.unsplash.com/photo-1527443224154-c46a3941b798?w=600',
            ],
            [
                'name' => 'Samsung Odyssey G7 32"',
                'description' => '32" 4K UHD, 144Hz, 1ms response. Curved VA panel with HDR600. NVIDIA G-Sync compatible. Immersive gaming experience.',
                'price' => 799.99,
                'stock' => 16,
                'category_id' => $catMonitors->id,
                'image' => 'https://images.unsplash.com/photo-1527443156131-5ab8a0701324?w=600',
            ],
            [
                'name' => 'LG UltraFine 32UN880-B',
                'description' => '32" 4K IPS panel with USB-C 60W PD. Ergo stand with C-Clamp. DCI-P3 95% color gamut. Perfect for designers and developers.',
                'price' => 699.99,
                'stock' => 14,
                'category_id' => $catMonitors->id,
                'image' => 'https://images.unsplash.com/photo-1585792180666-f7347c4908a7?w=600',
            ],
            [
                'name' => 'Dell UltraSharp U2723QE 27"',
                'description' => '27" 4K IPS Black technology. USB-C hub with 90W power delivery. Factory-calibrated Delta E < 2. Professional-grade color accuracy.',
                'price' => 619.99,
                'stock' => 19,
                'category_id' => $catMonitors->id,
                'image' => 'https://images.unsplash.com/photo-1536746803623-cef87080bfc8?w=600',
            ],
            [
                'name' => 'LG C3 42" OLED TV',
                'description' => '42" OLED evo 4K, 120Hz, G-Sync/FreeSync. Perfect as a gaming monitor. Infinite contrast, HDMI 2.1. Stunning picture quality.',
                'price' => 999.99,
                'stock' => 8,
                'category_id' => $catMonitors->id,
                'image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=600',
            ],

            // ========= Accessories (8 products) =========
            [
                'name' => 'Apple Magic Keyboard with Touch ID',
                'description' => 'Full-size keyboard with numeric keypad. Touch ID for secure unlocking. Wireless, rechargeable battery. Compatible with Mac with Apple Silicon.',
                'price' => 199.99,
                'stock' => 30,
                'category_id' => $catAccessories->id,
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=600',
            ],
            [
                'name' => 'Logitech MX Master 3S',
                'description' => 'Ergonomic wireless mouse with 8K DPI optical sensor. Quiet clicks, MagSpeed scroll wheel. USB-C, works on any surface. 70-day battery.',
                'price' => 99.99,
                'stock' => 35,
                'category_id' => $catAccessories->id,
                'image' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=600',
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Industry-leading noise canceling. 30-hour battery. Crystal-clear hands-free calling. Adaptive sound control. Premium wireless headphones.',
                'price' => 349.99,
                'stock' => 25,
                'category_id' => $catAccessories->id,
                'image' => 'https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?w=600',
            ],
            [
                'name' => 'CalDigit TS4 Thunderbolt 4 Dock',
                'description' => '18-port Thunderbolt 4 dock. 98W charging, 40Gbps bandwidth. 2.5Gb Ethernet, 3x Thunderbolt 4, 5x USB-A, 3x USB-C. The ultimate docking station.',
                'price' => 399.99,
                'stock' => 12,
                'category_id' => $catAccessories->id,
                'image' => 'https://images.unsplash.com/photo-1629425733761-caae3b5f2e50?w=600',
            ],
            [
                'name' => 'AirPods Pro 2nd Gen (USB-C)',
                'description' => 'Active Noise Cancellation, Adaptive Audio. Personalized Spatial Audio. USB-C charging case with Find My. IP54 dust and sweat resistant.',
                'price' => 249.99,
                'stock' => 40,
                'category_id' => $catAccessories->id,
                'image' => 'https://images.unsplash.com/photo-1603351154351-5e192bb3e203?w=600',
            ],
            [
                'name' => 'Razer DeathAdder V3 Pro',
                'description' => 'Wireless gaming mouse with 30K DPI optical sensor. 63g ultralight design. 90-hour battery life. Optical switches. Pro-level esports performance.',
                'price' => 149.99,
                'stock' => 22,
                'category_id' => $catAccessories->id,
                'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=600',
            ],
            [
                'name' => 'Keychron Q1 Pro',
                'description' => '75% wireless mechanical keyboard. Gateron Jupiter switches. Full aluminum body. QMK/VIA programmable. Hot-swappable. Premium typing experience.',
                'price' => 199.99,
                'stock' => 17,
                'category_id' => $catAccessories->id,
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=600',
            ],
            [
                'name' => 'Logitech C920s Pro HD Webcam',
                'description' => '1080p Full HD video. 78-degree field of view. Built-in privacy shutter. Dual omnidirectional mics. Autofocus. Perfect for video calls and streaming.',
                'price' => 69.99,
                'stock' => 45,
                'category_id' => $catAccessories->id,
                'image' => 'https://images.unsplash.com/photo-1585386959984-a4155224a1ad?w=600',
            ],

            // ========= Components (7 products) =========
            [
                'name' => 'AMD Ryzen 9 7950X',
                'description' => '16 cores / 32 threads. Boost clock up to 5.7GHz. 80MB cache. 170W TDP. AM5 socket. The ultimate desktop processor for creators.',
                'price' => 699.99,
                'stock' => 9,
                'category_id' => $catComponents->id,
                'image' => 'https://images.unsplash.com/photo-1555617778-4396cd5ae6a5?w=600',
            ],
            [
                'name' => 'NVIDIA GeForce RTX 4090',
                'description' => '24GB GDDR6X, Ada Lovelace architecture. 16384 CUDA cores. 4K gaming at 120+ FPS. DLSS 3.0, ray tracing. Requires 850W+ PSU.',
                'price' => 1999.99,
                'stock' => 4,
                'category_id' => $catComponents->id,
                'image' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?w=600',
            ],
            [
                'name' => 'Samsung 990 Pro 2TB NVMe SSD',
                'description' => 'PCIe 4.0, read 7450 MB/s, write 6900 MB/s. Samsung V-NAND 3-bit MLC. Hardware encryption. Perfect for gaming and content creation.',
                'price' => 229.99,
                'stock' => 28,
                'category_id' => $catComponents->id,
                'image' => 'https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?w=600',
            ],
            [
                'name' => 'Corsair Vengeance DDR5 32GB (2x16)',
                'description' => 'DDR5-5600MHz, CL36. Intel XMP 3.0 and AMD EXPO ready. Aluminum heat spreader. High-performance memory for gaming and workstations.',
                'price' => 109.99,
                'stock' => 32,
                'category_id' => $catComponents->id,
                'image' => 'https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?w=600',
            ],
            [
                'name' => 'Intel Core i9-14900K',
                'description' => '24 cores (8 P + 16 E) / 32 threads. Boost clock up to 6.0GHz. 36MB cache. LGA 1700. Best-in-class gaming and productivity performance.',
                'price' => 589.99,
                'stock' => 11,
                'category_id' => $catComponents->id,
                'image' => 'https://images.unsplash.com/photo-1555617778-4396cd5ae6a5?w=600',
            ],
            [
                'name' => 'ASUS ROG Strix Z790-E Gaming WiFi',
                'description' => 'Intel Z790 chipset, LGA 1700. DDR5 support, PCIe 5.0. WiFi 6E, 2.5Gb Ethernet. Extensive RGB. Premium gaming motherboard with robust VRM.',
                'price' => 449.99,
                'stock' => 13,
                'category_id' => $catComponents->id,
                'image' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?w=600',
            ],
            [
                'name' => 'Corsair RM850x Shift 850W PSU',
                'description' => '850W fully modular power supply. 80+ Gold certified. 135mm ML fan with zero RPM mode. Modern standby support. 10-year warranty.',
                'price' => 149.99,
                'stock' => 20,
                'category_id' => $catComponents->id,
                'image' => 'https://images.unsplash.com/photo-1555617778-4396cd5ae6a5?w=600',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
