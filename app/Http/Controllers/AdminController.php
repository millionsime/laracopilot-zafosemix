<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total_sales' => '$12,540',
            'new_orders' => 12,
            'active_customers' => 842,
            'pending_reviews' => 5
        ];

        $recent_orders = [
            [
                'id' => '#1001',
                'customer' => 'John Smith',
                'date' => '2023-11-15',
                'status' => 'Completed',
                'amount' => '$245.00'
            ],
            [
                'id' => '#1002',
                'customer' => 'Sarah Johnson',
                'date' => '2023-11-14',
                'status' => 'Processing',
                'amount' => '$128.50'
            ],
            [
                'id' => '#1003',
                'customer' => 'Michael Brown',
                'date' => '2023-11-13',
                'status' => 'Shipped',
                'amount' => '$340.75'
            ],
            [
                'id' => '#1004',
                'customer' => 'Emily Davis',
                'date' => '2023-11-12',
                'status' => 'Completed',
                'amount' => '$89.99'
            ],
            [
                'id' => '#1005',
                'customer' => 'David Wilson',
                'date' => '2023-11-11',
                'status' => 'Cancelled',
                'amount' => '$150.00'
            ]
        ];

        $top_products = [
            [
                'name' => 'Premium Widget',
                'sales' => 124,
                'revenue' => '$4,520.00'
            ],
            [
                'name' => 'Basic Gadget',
                'sales' => 89,
                'revenue' => '$2,345.00'
            ],
            [
                'name' => 'Advanced Tool',
                'sales' => 67,
                'revenue' => '$1,890.00'
            ],
            [
                'name' => 'Standard Kit',
                'sales' => 45,
                'revenue' => '$1,230.00'
            ]
        ];

        return view('admin.dashboard', compact('stats', 'recent_orders', 'top_products'));
    }

    public function products()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $products = [
            [
                'id' => 1,
                'name' => 'Premium Widget',
                'category' => 'Widgets',
                'price' => '$49.99',
                'stock' => 124,
                'status' => 'Active',
                'image' => 'https://image.pollinations.ai/prompt/modern%20widget%20product%20photography%20professional%20commercial%20lifestyle%20clean%20minimalist/800/600'
            ],
            [
                'id' => 2,
                'name' => 'Basic Gadget',
                'category' => 'Gadgets',
                'price' => '$29.99',
                'stock' => 89,
                'status' => 'Active',
                'image' => 'https://image.pollinations.ai/prompt/modern%20gadget%20product%20photography%20professional%20commercial%20lifestyle%20clean%20minimalist/800/600'
            ],
            [
                'id' => 3,
                'name' => 'Advanced Tool',
                'category' => 'Tools',
                'price' => '$79.99',
                'stock' => 67,
                'status' => 'Active',
                'image' => 'https://image.pollinations.ai/prompt/modern%20tool%20product%20photography%20professional%20commercial%20lifestyle%20clean%20minimalist/800/600'
            ],
            [
                'id' => 4,
                'name' => 'Standard Kit',
                'category' => 'Kits',
                'price' => '$39.99',
                'stock' => 45,
                'status' => 'Active',
                'image' => 'https://image.pollinations.ai/prompt/modern%20kit%20product%20photography%20professional%20commercial%20lifestyle%20clean%20minimalist/800/600'
            ],
            [
                'id' => 5,
                'name' => 'Deluxe Package',
                'category' => 'Packages',
                'price' => '$99.99',
                'stock' => 32,
                'status' => 'Active',
                'image' => 'https://image.pollinations.ai/prompt/modern%20package%20product%20photography%20professional%20commercial%20lifestyle%20clean%20minimalist/800/600'
            ]
        ];

        return view('admin.products', compact('products'));
    }

    public function orders()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $orders = [
            [
                'id' => '#1001',
                'customer' => 'John Smith',
                'date' => '2023-11-15',
                'status' => 'Completed',
                'amount' => '$245.00',
                'items' => 3
            ],
            [
                'id' => '#1002',
                'customer' => 'Sarah Johnson',
                'date' => '2023-11-14',
                'status' => 'Processing',
                'amount' => '$128.50',
                'items' => 2
            ],
            [
                'id' => '#1003',
                'customer' => 'Michael Brown',
                'date' => '2023-11-13',
                'status' => 'Shipped',
                'amount' => '$340.75',
                'items' => 5
            ],
            [
                'id' => '#1004',
                'customer' => 'Emily Davis',
                'date' => '2023-11-12',
                'status' => 'Completed',
                'amount' => '$89.99',
                'items' => 1
            ],
            [
                'id' => '#1005',
                'customer' => 'David Wilson',
                'date' => '2023-11-11',
                'status' => 'Cancelled',
                'amount' => '$150.00',
                'items' => 2
            ],
            [
                'id' => '#1006',
                'customer' => 'Jessica Taylor',
                'date' => '2023-11-10',
                'status' => 'Completed',
                'amount' => '$199.99',
                'items' => 4
            ],
            [
                'id' => '#1007',
                'customer' => 'Robert Anderson',
                'date' => '2023-11-09',
                'status' => 'Processing',
                'amount' => '$75.50',
                'items' => 1
            ]
        ];

        return view('admin.orders', compact('orders'));
    }

    public function customers()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $customers = [
            [
                'id' => 1,
                'name' => 'John Smith',
                'email' => 'john.smith@example.com',
                'phone' => '(555) 123-4567',
                'orders' => 8,
                'total_spent' => '$1,245.00',
                'status' => 'Active'
            ],
            [
                'id' => 2,
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@example.com',
                'phone' => '(555) 234-5678',
                'orders' => 5,
                'total_spent' => '$680.50',
                'status' => 'Active'
            ],
            [
                'id' => 3,
                'name' => 'Michael Brown',
                'email' => 'michael.brown@example.com',
                'phone' => '(555) 345-6789',
                'orders' => 12,
                'total_spent' => '$2,150.75',
                'status' => 'Active'
            ],
            [
                'id' => 4,
                'name' => 'Emily Davis',
                'email' => 'emily.davis@example.com',
                'phone' => '(555) 456-7890',
                'orders' => 3,
                'total_spent' => '$239.97',
                'status' => 'Active'
            ],
            [
                'id' => 5,
                'name' => 'David Wilson',
                'email' => 'david.wilson@example.com',
                'phone' => '(555) 567-8901',
                'orders' => 7,
                'total_spent' => '$980.00',
                'status' => 'Active'
            ],
            [
                'id' => 6,
                'name' => 'Jessica Taylor',
                'email' => 'jessica.taylor@example.com',
                'phone' => '(555) 678-9012',
                'orders' => 6,
                'total_spent' => '$1,199.96',
                'status' => 'Active'
            ],
            [
                'id' => 7,
                'name' => 'Robert Anderson',
                'email' => 'robert.anderson@example.com',
                'phone' => '(555) 789-0123',
                'orders' => 2,
                'total_spent' => '$151.00',
                'status' => 'Active'
            ]
        ];

        return view('admin.customers', compact('customers'));
    }

    public function settings()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $settings = [
            'site_name' => 'Business Solutions Inc.',
            'site_email' => 'info@businesssolutions.com',
            'site_phone' => '(555) 123-4567',
            'address' => '123 Business Street, Suite 400, New York, NY 10001',
            'currency' => 'USD',
            'tax_rate' => '8.25%',
            'maintenance_mode' => false,
            'notifications' => [
                'new_order' => true,
                'low_stock' => true,
                'system_alerts' => true
            ],
            'social_media' => [
                'facebook' => 'https://facebook.com/businesssolutions',
                'twitter' => 'https://twitter.com/businesssolutions',
                'linkedin' => 'https://linkedin.com/company/businesssolutions'
            ]
        ];

        return view('admin.settings', compact('settings'));
    }
}