<?php
require_once 'includes/header.php';
?>

<style>
    .glass-effect {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .hero-bg {
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.1) 0%, rgba(251, 207, 232, 0.2) 50%, rgba(253, 230, 240, 0.1) 100%),
            url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a" cx="50%" cy="50%"><stop offset="0%" stop-color="%23f9a8d4" stop-opacity="0.1"/><stop offset="100%" stop-color="%23ec4899" stop-opacity="0.05"/></radialGradient></defs><rect width="100%" height="100%" fill="url(%23a)"/></svg>');
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .hero-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.05) 0%, rgba(251, 207, 232, 0.1) 50%, rgba(253, 230, 240, 0.05) 100%);
    }

    /* Text & Gradient Styles */
    .text-gradient {
        background: linear-gradient(135deg, #ec4899, #f472b6, #f9a8d4);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .gold-gradient {
        background: linear-gradient(135deg, #f59e0b, #fbbf24, #fcd34d);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Card & Animation Styles */
    .card-hover {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .card-hover:hover {
        transform: translateY(-15px) scale(1.02);
    }

    .shimmer-effect::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        animation: shimmer 2s infinite;
    }

    .testimonial-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(254, 242, 248, 0.8) 100%);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .testimonial-card:hover {
        transform: translateY(-5px);
    }

    .floating-elements {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        pointer-events: none;
    }

    .floating-element {
        position: absolute;
        opacity: 0.1;
        animation: float 6s ease-in-out infinite;
    }

    .floating-element:nth-child(1) {
        top: 10%;
        left: 10%;
        animation-delay: 0s;
    }

    .floating-element:nth-child(2) {
        top: 20%;
        right: 15%;
        animation-delay: 2s;
    }

    .floating-element:nth-child(3) {
        bottom: 20%;
        left: 20%;
        animation-delay: 4s;
    }

    .floating-element:nth-child(4) {
        bottom: 10%;
        right: 10%;
        animation-delay: 1s;
    }

    @media (max-width: 768px) {
        .hero-bg {
            min-height: 70vh;
        }
    }
</style>

<section id="story-details" class="py-8 pt-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 items-center">
            <div class="animate-fade-in-up">
                <div class="mb-6">
                    <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Founded on
                        Beauty</span>
                    <h2 class="font-playfair text-5xl font-bold text-gray-800 mt-2 mb-6">The Illumoria Legacy</h2>
                </div>
                <p class="font-light text-lg text-gray-600 mb-6 leading-relaxed">
                    <span class="font-semibold text-primary-600">Illumoria</span> was born from a passionate belief that
                    beauty should be both luxurious and accessible.
                    Our founders, a team of beauty enthusiasts and industry experts, recognized a gap in the market for
                    products that combine
                    premium quality with affordability, never compromising on either.
                </p>
                <p class="font-light text-lg text-gray-600 mb-6 leading-relaxed">
                    What started as a small collection of handcrafted makeup has blossomed into a comprehensive beauty
                    brand that serves
                    thousands of customers worldwide. Each product tells a story of meticulous attention to detail,
                    innovative formulation,
                    and our unwavering commitment to helping you shine.
                </p>
                <div class="flex items-center space-x-8 text-center">
                    <div>
                        <div class="text-3xl font-bold text-primary-500">50K+</div>
                        <div class="text-sm text-gray-600">Happy Customers</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-gold-500">200+</div>
                        <div class="text-sm text-gray-600">Premium Products</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-blush-500">5+</div>
                        <div class="text-sm text-gray-600">Years of Excellence</div>
                    </div>
                </div>
            </div>
            <div class="animate-slide-in-right">
                <div class="relative">
                    <div class="bg-from-primary-100 to-blush-100 rounded-3xl p-8 shadow-lg">
                        <div class="bg-white rounded-2xl p-4 shadow-md">
                            <div class="w-full h-85 rounded-xl flex items-center justify-center">
                                <img src="uploads/banner.avif" alt="Banner Image"
                                    class="rounded-xl max-w-full max-h-full object-contain">
                            </div>
                        </div>
                    </div>
                    <div
                        class="absolute -bottom-6 -right-6 w-32 h-32 bg-gold-200 rounded-full animate-float opacity-60">
                    </div>
                    <div class="absolute -top-6 -left-6 w-24 h-24 bg-primary-200 rounded-full animate-float opacity-40"
                        style="animation-delay: 2s;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="mission" class="py-8 bg-gradient-to-br from-primary-50 to-blush-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Our Foundation</span>
            <h2 class="font-playfair text-5xl font-bold text-gray-800 mt-2 mb-6">Mission & Values</h2>
            <p class="font-light text-xl text-gray-600 max-w-3xl mx-auto">
                At the heart of Illumoria lies our commitment to quality, beauty, affordability, and empowering
                self-expression.
                These pillars guide everything we do.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div
                class="card-hover bg-white p-8 rounded-3xl shadow-md text-center group relative overflow-hidden animate-fade-in-up">
                <div
                    class="shimmer-effect absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                </div>
                <div class="relative z-10">
                    <div
                        class="w-20 h-20 mx-auto mb-6 bg-primary-100 rounded-full flex items-center justify-center group-hover:bg-primary-200 transition-colors">
                        <svg class="w-10 h-10 text-primary-500" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2zM12 15.4l3.76 1.98-.72-4.19 3.04-2.96-4.21-.61L12 6.1l-1.87 3.52-4.21.61 3.04 2.96-.72 4.19L12 15.4z" />
                        </svg>
                    </div>
                    <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-3">Premium Quality</h3>
                    <p class="font-light text-gray-600">We source only the finest ingredients and materials, ensuring
                        every product meets the highest standards of excellence and safety.</p>
                </div>
            </div>

            <div class="card-hover bg-white p-8 rounded-3xl shadow-md text-center group relative overflow-hidden animate-fade-in-up"
                style="animation-delay: 0.2s;">
                <div
                    class="shimmer-effect absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                </div>
                <div class="relative z-10">
                    <div
                        class="w-20 h-20 mx-auto mb-6 bg-gold-100 rounded-full flex items-center justify-center group-hover:bg-gold-200 transition-colors">
                        <svg class="w-10 h-10 text-gold-500" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z" />
                            <path d="M7 12l3 3 7-7" />
                        </svg>
                    </div>
                    <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-3">True Beauty</h3>
                    <p class="font-light text-gray-600">Beauty radiates from within. Our products enhance your natural
                        features while celebrating your unique essence and individual style.</p>
                </div>
            </div>

            <div class="card-hover bg-white p-8 rounded-3xl shadow-md text-center group relative overflow-hidden animate-fade-in-up"
                style="animation-delay: 0.4s;">
                <div
                    class="shimmer-effect absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                </div>
                <div class="relative z-10">
                    <div
                        class="w-20 h-20 mx-auto mb-6 bg-blush-100 rounded-full flex items-center justify-center group-hover:bg-blush-200 transition-colors">
                        <svg class="w-10 h-10 text-blush-500" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z" />
                            <path d="M8 10h2v6H8zm6-2h2v8h-2z" />
                        </svg>
                    </div>
                    <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-3">Smart Affordability</h3>
                    <p class="font-light text-gray-600">Luxury shouldn't be exclusive. We make premium beauty accessible
                        to everyone without compromising on quality or performance.</p>
                </div>
            </div>

            <div class="card-hover bg-white p-8 rounded-3xl shadow-md text-center group relative overflow-hidden animate-fade-in-up"
                style="animation-delay: 0.6s;">
                <div
                    class="shimmer-effect absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                </div>
                <div class="relative z-10">
                    <div
                        class="w-20 h-20 mx-auto mb-6 bg-purple-100 rounded-full flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                        <svg class="w-10 h-10 text-purple-500" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z" />
                            <path d="M12 6v12M6 12h12" />
                        </svg>
                    </div>
                    <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-3">Self-Expression</h3>
                    <p class="font-light text-gray-600">We believe makeup is art and you are the canvas. Our products
                        empower you to express your creativity and confidence boldly.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">The Illumoria
                Difference</span>
            <h2 class="font-playfair text-5xl font-bold text-gray-800 mt-2 mb-6">Why Choose Illumoria</h2>
            <p class="font-light text-xl text-gray-600 max-w-3xl mx-auto">
                Discover what sets us apart in the world of beauty and why thousands of customers trust Illumoria for
                their daily radiance.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div
                class="card-hover bg-gradient-to-br from-primary-50 to-primary-100 p-8 rounded-3xl shadow-md group animate-fade-in-up">
                <div
                    class="w-16 h-16 bg-primary-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M9 11H7v9a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-6c-1.1 0-2 .9-2 2v2zm6.5-5C16.9 6 18 7.1 18 8.5S16.9 11 15.5 11H15V8.5c0-1.1-.9-2-2-2H9.5C8.1 6.5 7 5.4 7 4S8.1 1.5 9.5 1.5s2.5 1.1 2.5 2.5v2h1.5z" />
                    </svg>
                </div>
                <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-4">Handcrafted Collections</h3>
                <p class="font-light text-gray-600 leading-relaxed">Every product is carefully curated and crafted with
                    attention to detail, ensuring unique formulations that deliver exceptional results.</p>
            </div>

            <div class="card-hover bg-gradient-to-br from-gold-50 to-gold-100 p-8 rounded-3xl shadow-md group animate-fade-in-up"
                style="animation-delay: 0.2s;">
                <div
                    class="w-16 h-16 bg-gold-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                    </svg>
                </div>
                <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-4">Premium Ingredients</h3>
                <p class="font-light text-gray-600 leading-relaxed">We source the finest natural and innovative
                    ingredients from around the world to create products that are both effective and gentle.</p>
            </div>

            <div class="card-hover bg-gradient-to-br from-blush-50 to-blush-100 p-8 rounded-3xl shadow-md group animate-fade-in-up"
                style="animation-delay: 0.4s;">
                <div
                    class="w-16 h-16 bg-blush-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z" />
                        <path d="M16.5 10.5L11 16l-3.5-3.5L9 11l2 2 4.5-4.5z" />
                    </svg>
                </div>
                <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-4">Trusted by Thousands</h3>
                <p class="font-light text-gray-600 leading-relaxed">Join our community of over 50,000 satisfied
                    customers who trust Illumoria for their daily beauty routine and special occasions.</p>
            </div>

            <div class="card-hover bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-3xl shadow-md group animate-fade-in-up md:col-span-2 lg:col-span-3"
                style="animation-delay: 0.6s;">
                <div class="text-center max-w-4xl mx-auto">
                    <div
                        class="w-20 h-20 bg-purple-500 rounded-2xl flex items-center justify-center mb-6 mx-auto group-hover:scale-110 transition-transform">
                        <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z" />
                            <path d="M7 12l3 3 7-7" />
                        </svg>
                    </div>
                    <h3 class="font-playfair text-3xl font-bold text-gray-800 mb-4">Sustainable & Ethical Practices</h3>
                    <p class="font-light text-lg text-gray-600 leading-relaxed">We're committed to responsible beauty.
                        Our packaging is eco-friendly, our practices are cruelty-free, and we support sustainable
                        sourcing to protect our planet for future generations.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">What Our Customers Say</span>
            <h2 class="font-playfair text-5xl font-bold text-gray-800 mt-2 mb-6">Love Stories</h2>
            <p class="font-light text-xl text-gray-600 max-w-3xl mx-auto">
                Don't just take our word for it. Here's what our beautiful community has to say about their Illumoria
                experience.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="testimonial-card p-8 rounded-3xl shadow-md animate-fade-in-up">
                <div class="flex items-center mb-6">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center text-white font-bold text-xl">
                        SM
                    </div>
                    <div class="ml-4">
                        <h4 class="font-semibold text-gray-800">Syeda Muntaha</h4>
                        <div class="flex text-gold-400">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <p class="font-light text-gray-600 leading-relaxed italic">
                    "Illumoria's foundation is absolutely incredible! It gives me that perfect, natural glow that lasts
                    all day. I've never felt more confident in my skin. The quality is outstanding and the price point
                    is so reasonable."
                </p>
            </div>

            <div class="testimonial-card p-8 rounded-3xl shadow-md animate-fade-in-up" style="animation-delay: 0.2s;">
                <div class="flex items-center mb-6">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-gold-400 to-gold-600 rounded-full flex items-center justify-center text-white font-bold text-xl">
                        FR
                    </div>
                    <div class="ml-4">
                        <h4 class="font-semibold text-gray-800">Florance Robert</h4>
                        <div class="flex text-gold-400">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <p class="font-light text-gray-600 leading-relaxed italic">
                    "The lipstick collection is divine! The colors are so rich and pigmented, and they feel like silk on
                    my lips. I love how Illumoria makes luxury makeup accessible to everyone without compromising on
                    quality."
                </p>
            </div>

            <div class="testimonial-card p-8 rounded-3xl shadow-md animate-fade-in-up" style="animation-delay: 0.4s;">
                <div class="flex items-center mb-6">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-blush-400 to-blush-600 rounded-full flex items-center justify-center text-white font-bold text-xl">
                        MA
                    </div>
                    <div class="ml-4">
                        <h4 class="font-semibold text-gray-800">Mahnoor</h4>
                        <div class="flex text-gold-400">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <p class="font-light text-gray-600 leading-relaxed italic">
                    "I'm obsessed with the eyeshadow palettes! The blendability is amazing and the staying power is
                    incredible. Illumoria has become my go-to brand for all my makeup needs. Highly recommend!"
                </p>
            </div>
        </div>

        <div
            class="mt-16 rounded-3xl bg-gradient-to-br from-primary-50 via-white to-blush-50 text-center animate-fade-in-up">
            <div class="glass-effect max-w-4xl mx-auto p-12 rounded-3xl">
                <svg class="w-16 h-16 text-primary-300 mx-auto mb-6" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983z" />
                    <path
                        d="M0 21v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                </svg>
                <blockquote class="font-playfair text-3xl font-medium text-gray-700 mb-6 leading-relaxed">
                    "Beauty is not about being perfect. It's about being confident, authentic, and letting your inner
                    light shine through."
                </blockquote>
                <div class="text-primary-500 font-semibold">
                    — The Illumoria Philosophy
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all animated elements
    document.querySelectorAll('.animate-fade-in-up, .animate-slide-in-right, .card-hover').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        observer.observe(el);
    });

    // Add parallax effect to floating elements
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = document.querySelectorAll('.floating-element');
        const speed = 0.5;

        parallax.forEach((element, index) => {
            const yPos = -(scrolled * speed * (index + 1) * 0.1);
            element.style.transform = `translateY(${yPos}px)`;
        });
    });

    window.addEventListener('load', () => {
        document.body.classList.add('loaded');
    });
</script>

<?php
require_once 'includes/footer.php';
?>