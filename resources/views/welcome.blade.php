@extends('layouts.app')

@section('title', 'Business Solutions - Innovative Solutions for Your Business')

@section('content')
    <!-- Hero Section -->
    <section class="hero-bg text-white py-20 md:py-32 animate-on-scroll">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 animate-fade-in">Innovative Solutions for Your Business</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto animate-slide-up animation-delay-200">We provide cutting-edge technology and expert consulting to help your business grow and succeed.</p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4 animate-slide-up animation-delay-400">
                <a href="#services" class="bg-white text-blue-600 hover:bg-gray-100 px-8 py-4 rounded-md text-lg font-medium transition duration-300">Explore Services</a>
                <a href="#contact" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-blue-600 px-8 py-4 rounded-md text-lg font-medium transition duration-300">Get in Touch</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4 animate-on-scroll">Our Key Features</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto animate-on-scroll animation-delay-200">Discover the powerful features that set us apart from the competition.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($features as $feature)
                    <div class="feature-card bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition duration-300 animate-on-scroll animation-delay-{{ $loop->index * 100 }}">
                        <div class="w-16 h-16 bg-{{ $feature['color'] }}-100 text-{{ $feature['color'] }}-600 rounded-full flex items-center justify-center mb-6 mx-auto">
                            <i class="fas fa-{{ $feature['icon'] }} text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3 text-center">{{ $feature['title'] }}</h3>
                        <p class="text-gray-600 text-center">{{ $feature['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-10 md:mb-0 animate-on-scroll">
                    <img src="https://image.pollinations.ai/prompt/modern%20business%20team%20collaboration%20office%20workplace%20professional%20clean%20minimalist/800/600" alt="Our Team" class="rounded-lg shadow-xl">
                </div>
                <div class="md:w-1/2 md:pl-12 animate-on-scroll animation-delay-200">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">About BusinessSolutions</h2>
                    <p class="text-gray-600 mb-6">Founded in 2010, BusinessSolutions has been helping businesses of all sizes achieve their goals through innovative technology solutions and expert consulting services.</p>
                    <p class="text-gray-600 mb-6">Our team of experienced professionals combines technical expertise with deep industry knowledge to deliver solutions that drive real business value.</p>
                    <p class="text-gray-600 mb-8">With a client base spanning multiple industries, we understand the unique challenges each business faces and tailor our solutions accordingly.</p>
                    <a href="/about" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md text-lg font-medium transition duration-300">Learn More About Us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4 animate-on-scroll">Our Services</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto animate-on-scroll animation-delay-200">Comprehensive solutions tailored to your business needs.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($services as $service)
                    <div class="service-card bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition duration-300 animate-on-scroll animation-delay-{{ $loop->index * 100 }}">
                        <div class="w-16 h-16 bg-{{ $service['color'] }}-100 text-{{ $service['color'] }}-600 rounded-full flex items-center justify-center mb-6 mx-auto">
                            <i class="fas fa-{{ $service['icon'] }} text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-3 text-center">{{ $service['title'] }}</h3>
                        <p class="text-gray-600 text-center mb-4">{{ $service['description'] }}</p>
                        <a href="/services#{{ strtolower(str_replace(' ', '-', $service['title'])) }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center justify-center">
                            Learn More <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-gradient-to-br from-gray-900 to-gray-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4 animate-on-scroll">What Our Clients Say</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto animate-on-scroll animation-delay-200">Hear from businesses that have grown with our solutions.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-8 shadow-lg animate-on-scroll animation-delay-100">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full bg-blue-500 flex items-center justify-center mr-4">
                            <i class="fas fa-quote-left text-2xl text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-lg">Sarah Johnson</h4>
                            <p class="text-gray-300">CEO, TechCorp</p>
                        </div>
                    </div>
                    <p class="text-gray-200 italic">"BusinessSolutions transformed our operations with their cutting-edge technology solutions. Their team's expertise and dedication made all the difference."</p>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-8 shadow-lg animate-on-scroll animation-delay-200">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full bg-green-500 flex items-center justify-center mr-4">
                            <i class="fas fa-quote-left text-2xl text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-lg">Michael Brown</h4>
                            <p class="text-gray-300">Marketing Director, GlobalBrands</p>
                        </div>
                    </div>
                    <p class="text-gray-200 italic">"The digital marketing strategies provided by BusinessSolutions significantly boosted our online presence and sales. Highly recommended!"</p>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-8 shadow-lg animate-on-scroll animation-delay-300">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 rounded-full bg-purple-500 flex items-center justify-center mr-4">
                            <i class="fas fa-quote-left text-2xl text-white"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-lg">Emily Davis</h4>
                            <p class="text-gray-300">Operations Manager, RetailPlus</p>
                        </div>
                    </div>
                    <p class="text-gray-200 italic">"BusinessSolutions' software development team delivered a solution that perfectly fits our business needs. Excellent communication and results."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4 animate-on-scroll">Get in Touch</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto animate-on-scroll animation-delay-200">We'd love to hear from you. Let's start a conversation about how we can help your business grow.</p>
            </div>

            <div class="max-w-3xl mx-auto bg-gray-50 rounded-lg p-8 shadow-md animate-on-scroll animation-delay-300">
                <form action="#" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                            <input type="text" id="name" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                    </div>
                    <div class="mb-6">
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                        <input type="text" id="subject" name="subject" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                    <div class="mb-6">
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                        <textarea id="message" name="message" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" required></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-md text-lg font-medium transition duration-300">Send Message</button>
                    </div>
                </form>
            </div>

            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center animate-on-scroll animation-delay-400">
                    <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Our Location</h3>
                    <p class="text-gray-600">123 Business Street, Suite 400<br>New York, NY 10001</p>
                </div>
                <div class="text-center animate-on-scroll animation-delay-500">
                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Phone Number</h3>
                    <p class="text-gray-600">(555) 123-4567</p>
                </div>
                <div class="text-center animate-on-scroll animation-delay-600">
                    <div class="w-16 h-16 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Email Address</h3>
                    <p class="text-gray-600">info@businesssolutions.com</p>
                </div>
            </div>
        </div>
    </section>
@endsection