<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Admin;
use App\Models\Vendor;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductReview;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'status' => true],
            ['name' => 'Fashion', 'slug' => 'fashion', 'status' => true],
            ['name' => 'Home & Living', 'slug' => 'home-living', 'status' => true],
            ['name' => 'Sports', 'slug' => 'sports', 'status' => true],
            ['name' => 'Books', 'slug' => 'books', 'status' => true],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create Vendors
        $vendors = [
            [
                'name' => 'John Seller',
                'email' => 'vendor@gmail.com',
                'password' => Hash::make('password'),
                'shop_name' => 'Tech Haven',
                'shop_slug' => 'tech-haven',
                'phone' => '+1234567890',
                'address' => '123 Tech Street, Silicon Valley',
                'city' => 'San Francisco',
                'state' => 'California',
                'country' => 'USA',
                'zip_code' => '94102',
                'latitude' => 37.7749,
                'longitude' => -122.4194,
                'description' => 'Your one-stop shop for the latest tech gadgets and electronics.',
                'status' => 'active',
                'verified_at' => now(),
            ],
            [
                'name' => 'Sarah Fashion',
                'email' => 'vendor2@gmail.com',
                'password' => Hash::make('password'),
                'shop_name' => 'Fashion Hub',
                'shop_slug' => 'fashion-hub',
                'phone' => '+1234567891',
                'address' => '456 Fashion Ave, New York',
                'city' => 'New York',
                'state' => 'New York',
                'country' => 'USA',
                'zip_code' => '10001',
                'latitude' => 40.7128,
                'longitude' => -74.0060,
                'description' => 'Trendy fashion for everyone. Latest styles at affordable prices.',
                'status' => 'active',
                'verified_at' => now(),
            ],
            [
                'name' => 'Mike Home',
                'email' => 'vendor3@gmail.com',
                'password' => Hash::make('password'),
                'shop_name' => 'Home Essentials',
                'shop_slug' => 'home-essentials',
                'phone' => '+1234567892',
                'address' => '789 Home Blvd, Los Angeles',
                'city' => 'Los Angeles',
                'state' => 'California',
                'country' => 'USA',
                'zip_code' => '90001',
                'latitude' => 34.0522,
                'longitude' => -118.2437,
                'description' => 'Everything you need to make your house a home.',
                'status' => 'active',
                'verified_at' => now(),
            ],
        ];

        foreach ($vendors as $vendorData) {
            Vendor::create($vendorData);
        }

        // Create Products
        $products = [
            // Tech Haven Products
            [
                'vendor_id' => 1,
                'category_id' => 1,
                'name' => 'Wireless Bluetooth Headphones',
                'slug' => 'wireless-bluetooth-headphones',
                'thumb_image' => 'products/headphones.jpg',
                'qty' => 50,
                'short_description' => 'Premium noise-cancelling wireless headphones',
                'long_description' => 'Experience superior sound quality with our premium wireless headphones featuring active noise cancellation, 30-hour battery life, and comfortable over-ear design.',
                'price' => 199.99,
                'offer_price' => 149.99,
                'is_approved' => true,
                'status' => true,
            ],
            [
                'vendor_id' => 1,
                'category_id' => 1,
                'name' => 'Smart Watch Pro',
                'slug' => 'smart-watch-pro',
                'thumb_image' => 'products/smartwatch.jpg',
                'qty' => 30,
                'short_description' => 'Advanced fitness tracking smartwatch',
                'long_description' => 'Track your health and fitness goals with our advanced smartwatch featuring heart rate monitoring, GPS, and 7-day battery life.',
                'price' => 299.99,
                'is_approved' => true,
                'status' => true,
            ],
            // Fashion Hub Products
            [
                'vendor_id' => 2,
                'category_id' => 2,
                'name' => 'Designer Leather Jacket',
                'slug' => 'designer-leather-jacket',
                'thumb_image' => 'products/jacket.jpg',
                'qty' => 20,
                'short_description' => 'Premium genuine leather jacket',
                'long_description' => 'Handcrafted from the finest genuine leather, this jacket combines style and durability for the modern fashion enthusiast.',
                'price' => 399.99,
                'offer_price' => 299.99,
                'is_approved' => true,
                'status' => true,
            ],
            [
                'vendor_id' => 2,
                'category_id' => 2,
                'name' => 'Cotton T-Shirt Pack (3-Pack)',
                'slug' => 'cotton-tshirt-pack',
                'thumb_image' => 'products/tshirts.jpg',
                'qty' => 100,
                'short_description' => 'Comfortable 100% cotton t-shirts',
                'long_description' => 'Premium quality cotton t-shirts in various colors. Perfect for everyday wear.',
                'price' => 49.99,
                'is_approved' => true,
                'status' => true,
            ],
            // Home Essentials Products
            [
                'vendor_id' => 3,
                'category_id' => 3,
                'name' => 'Modern Table Lamp',
                'slug' => 'modern-table-lamp',
                'thumb_image' => 'products/lamp.jpg',
                'qty' => 40,
                'short_description' => 'Elegant LED table lamp',
                'long_description' => 'Illuminate your space with this modern LED table lamp featuring adjustable brightness and sleek design.',
                'price' => 79.99,
                'is_approved' => true,
                'status' => true,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }

        // Create Users (Customers)
        $users = [
            [
                'name' => 'Test User',
                'email' => 'user@gmail.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Jane Customer',
                'email' => 'customer@gmail.com',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        // Create Sample Orders
        $order = Order::create([
            'invoice_id' => 'ORD-' . strtoupper(Str::random(8)),
            'user_id' => 1,
            'sub_total' => 199.99,
            'delivery_charge' => 10.00,
            'total' => 209.99,
            'payment_method' => 'stripe',
            'payment_status' => 'completed',
            'order_status' => 'delivered',
            'order_address' => '123 Main St, New York, NY 10001',
            'shipping_address' => '123 Main St, New York, NY 10001',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => 1,
            'vendor_id' => 1,
            'product_name' => 'Wireless Bluetooth Headphones',
            'qty' => 1,
            'unit_price' => 149.99,
            'total_price' => 149.99,
        ]);

        // Create Sample Reviews
        ProductReview::create([
            'product_id' => 1,
            'user_id' => 1,
            'rating' => 5,
            'review' => 'Excellent product! Sound quality is amazing and battery life is great.',
            'status' => true,
        ]);

        ProductReview::create([
            'product_id' => 1,
            'user_id' => 2,
            'rating' => 4,
            'review' => 'Very good headphones, comfortable to wear for long periods.',
            'status' => true,
        ]);
    }
}
