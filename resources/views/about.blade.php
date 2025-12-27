@extends('layouts.app')

@section('title', 'About Us - Business Solutions')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20 md:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6">About BusinessSolutions</h1>
            <p class="text-xl md:text-2xl max-w-3xl mx-auto">Innovative technology solutions for your business growth</p>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Story</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">How we started and grew to become a leading technology solutions provider</p>
            </div>

            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-10 md:mb-0">
                    <img src="https://image.pollinations.ai/prompt/modern%20business%20office%20workplace%20collaboration%20professional%20clean%20minimalist/800/600" alt="Our Office" class="rounded-lg shadow-xl">
                </div>
                <div class="md:w-1/2 md:pl-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Founded in 2010</h3>
                    <p class="text-gray-600 mb-4">BusinessSolutions was founded by a group of technology enthusiasts who saw the potential in combining innovative solutions with expert consulting. What started as a small team in a shared office has grown into a full-service technology solutions provider serving clients across multiple industries.</p>
                    <p class="text-gray-600 mb-4">Our journey began with a simple mission: to help businesses leverage technology to achieve their goals. Over the years, we've expanded our services, developed specialized solutions, and built a reputation for delivering exceptional results.</p>
                    <p class="text-gray-600">Today, we're proud to serve clients of all sizes, from startups to Fortune 500 companies, helping them navigate the complexities of the digital landscape and achieve their business objectives.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Meet Our Team</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">The talented professionals behind BusinessSolutions</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($team as $member)
                    <div class="team-card bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                        <img src="{{ $member['image'] }}" alt="{{ $member['name'] }}" class="w-full h-64 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-900 mb-1">{{ $member['name'] }}</h3>
                            <p class="text-blue-600 font-medium mb-3">{{ $member['position'] }}</p>
                            <p class="text-gray-600">{{ $member['bio'] }}</p>
                            <div class="mt-4 flex space-x-4">
                                <a href="#" class="text-gray-400 hover:text-blue-600 transition duration-300">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-blue-600 transition duration-300">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="text-gray-400 hover:text-blue-600 transition duration-300">
                                    <i class="fab fa-envelope"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Our Values Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Core Values</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">The principles that guide everything we do</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-blue-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                    <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <i class="fas fa-lightbulb text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2 text-center">Innovation</h3>
                    <p class="text-gray-600 text-center">We constantly seek new and better ways to solve problems and deliver value to our clients.</p>
                </div>

                <div class="bg-green-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2 text-center">Customer Focus</h3>
                    <p class="text-gray-600 text-center">Our clients' success is our success. We prioritize their needs and work tirelessly to exceed expectations.</p>
                </div>

                <div class="bg-purple-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                    <div class="w-16 h-16 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <i class="fas fa-handshake text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2 text-center">Integrity</h3>
                    <p class="text-gray-600 text-center">We conduct our business with honesty, transparency, and ethical standards in all our dealings.</p>
                </div>

                <div class="bg-orange-50 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300">
                    <div class="w-16 h-16 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <i class="fas fa-rocket text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2 text-center">Excellence</h3>
                    <p class="text-gray-600 text-center">We strive for excellence in everything we do, delivering high-quality solutions and services.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Approach Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Approach</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">How we work with our clients to deliver exceptional results</p>
            </div>

            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 md:pr-12 mb-10 md:mb-0">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Client-Centric Solutions</h3>
                    <p class="text-gray-600 mb-4">At BusinessSolutions, we believe that every business is unique, and our approach reflects that understanding. We take the time to listen to our clients, understand their specific needs and challenges, and develop tailored solutions that address their particular requirements.</p>
                    <p class="text-gray-600 mb-4">Our client-centric approach ensures that we not only deliver technology solutions but also provide the guidance and support needed to implement them effectively and achieve measurable results.</p>
                    <p class="text-gray-600">We work closely with our clients throughout the entire process, from initial consultation and planning to implementation, training, and ongoing support.</p>
                </div>
                <div class="md:w-1/2">
                    <img src="https://image.pollinations.ai/prompt/modern%20business%20consultation%20meeting%20professional%20clean%20minimalist/800/600" alt="Our Approach" class="rounded-lg shadow-xl">
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="py-16 bg-gradient-to-r from-blue-600 to-blue-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-6">Ready to Grow Your Business?</h2>
            <p class="text-xl mb-8 max-w-3xl mx-auto">Let's discuss how BusinessSolutions can help you achieve your goals and drive success.</p>
            <a href="/contact" class="bg-white text-blue-600 hover:bg-gray-100 px-8 py-4 rounded-md text-lg font-medium transition duration-300">Contact Us Today</a>
        </div>
    </section>
@endsection