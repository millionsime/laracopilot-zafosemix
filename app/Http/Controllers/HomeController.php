<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $features = [
            [
                'title' => 'Advanced Analytics',
                'description' => 'Get deep insights into your business performance with real-time analytics and custom reports.',
                'icon' => 'chart-line',
                'color' => 'blue'
            ],
            [
                'title' => 'Enterprise Security',
                'description' => 'Comprehensive security solution with encryption and threat detection.',
                'icon' => 'shield-check',
                'color' => 'green'
            ],
            [
                'title' => 'Automated Workflows',
                'description' => 'Streamline your operations with automated processes and integrations.',
                'icon' => 'cog',
                'color' => 'purple'
            ],
            [
                'title' => 'Customer Support',
                'description' => '24/7 customer support with live chat and ticketing system.',
                'icon' => 'headset',
                'color' => 'orange'
            ]
        ];

        $services = [
            [
                'title' => 'Business Consulting',
                'description' => 'Expert advice to help you grow your business and achieve your goals.',
                'icon' => 'briefcase',
                'color' => 'blue'
            ],
            [
                'title' => 'Software Development',
                'description' => 'Custom software solutions tailored to your specific business needs.',
                'icon' => 'code',
                'color' => 'green'
            ],
            [
                'title' => 'Digital Marketing',
                'description' => 'Comprehensive digital marketing strategies to boost your online presence.',
                'icon' => 'chart-bar',
                'color' => 'purple'
            ],
            [
                'title' => 'IT Support',
                'description' => 'Reliable IT support and maintenance services for your business.',
                'icon' => 'server',
                'color' => 'orange'
            ]
        ];

        return view('welcome', compact('features', 'services'));
    }

    public function about()
    {
        $team = [
            [
                'name' => 'John Smith',
                'position' => 'CEO',
                'bio' => 'John has over 20 years of experience in the tech industry and is passionate about helping businesses grow.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20CEO%20headshot%20business%20portrait%20corporate%20clean%20modern/400/400'
            ],
            [
                'name' => 'Sarah Johnson',
                'position' => 'CTO',
                'bio' => 'Sarah is a technology expert with a focus on software development and innovation.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20CTO%20headshot%20business%20portrait%20corporate%20clean%20modern/400/400'
            ],
            [
                'name' => 'Michael Brown',
                'position' => 'Marketing Director',
                'bio' => 'Michael brings years of marketing experience to help businesses reach their target audience.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20Marketing%20Director%20headshot%20business%20portrait%20corporate%20clean%20modern/400/400'
            ]
        ];

        return view('about', compact('team'));
    }

    public function services()
    {
        $services = [
            [
                'title' => 'Business Consulting',
                'description' => 'Expert advice to help you grow your business and achieve your goals.',
                'icon' => 'briefcase',
                'color' => 'blue',
                'features' => [
                    'Strategic planning',
                    'Market analysis',
                    'Financial consulting',
                    'Operational efficiency'
                ]
            ],
            [
                'title' => 'Software Development',
                'description' => 'Custom software solutions tailored to your specific business needs.',
                'icon' => 'code',
                'color' => 'green',
                'features' => [
                    'Web applications',
                    'Mobile apps',
                    'Enterprise solutions',
                    'Cloud services'
                ]
            ],
            [
                'title' => 'Digital Marketing',
                'description' => 'Comprehensive digital marketing strategies to boost your online presence.',
                'icon' => 'chart-bar',
                'color' => 'purple',
                'features' => [
                    'SEO optimization',
                    'Social media marketing',
                    'Content marketing',
                    'Email campaigns'
                ]
            ],
            [
                'title' => 'IT Support',
                'description' => 'Reliable IT support and maintenance services for your business.',
                'icon' => 'server',
                'color' => 'orange',
                'features' => [
                    '24/7 monitoring',
                    'Network security',
                    'Data backup',
                    'Technical support'
                ]
            ]
        ];

        return view('services', compact('services'));
    }

    public function contact()
    {
        return view('contact');
    }
}