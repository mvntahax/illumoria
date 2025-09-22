<?php

require_once 'includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$success = $_SESSION['successMessage'] ?? '';
$error = $_SESSION['errorMessage'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact'])) {
    if (empty($_POST['firstName']) || empty($_POST['lastName']) || empty($_POST['email']) || empty($_POST['subject']) || empty($_POST['message'])) {
        setErrorMessage("All fields are required.");
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        setErrorMessage("Invalid email format.");
    } else {
        $userId = $_SESSION['user']['id'] ?? null;
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];

        $contact = mysqli_query($conn, "INSERT INTO contact_messages(user_id,first_name,last_name,email,phone_number,subject,message,created_at) VALUES('$userId','$firstName','$lastName','$email','$phone','$subject','$message',NOW())");

        if ($contact) {
            setSuccessMessage("Thank you! Your message has been sent successfully.");
            redirect('/contact.php');
        } else {
            setErrorMessage("Error sending message: " . mysqli_error($conn));
        }
    }
}
?>

<style>
    .glass-effect {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .contact-bg {
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.1) 0%, rgba(251, 207, 232, 0.2) 50%, rgba(253, 230, 240, 0.1) 100%), radial-gradient(circle at 20% 80%, rgba(238, 134, 56, 0.1) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(245, 158, 11, 0.1) 0%, transparent 50%);
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .contact-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.05) 0%, rgba(251, 207, 232, 0.1) 50%, rgba(253, 230, 240, 0.05) 100%);
    }

    .text-gradient {
        background: linear-gradient(135deg, #ec4899, #f472b6, #f9a8d4);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .form-input {
        transition: all 0.3s ease;
        border: 2px solid transparent;
        background: rgba(255, 255, 255, 0.9);
    }

    .form-input:focus {
        border-color: #F5A3CC;
        background: rgba(255, 255, 255, 1);
        transform: translateY(-1px);
    }

    .contact-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
    }

    .floating-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        pointer-events: none;
    }

    .floating-shape {
        position: absolute;
        opacity: 0.1;
        animation: float 8s ease-in-out infinite;
    }

    .floating-shape:nth-child(1) {
        top: 10%;
        left: 10%;
        animation-delay: 0s;
        animation-duration: 6s;
    }

    .floating-shape:nth-child(2) {
        top: 20%;
        right: 15%;
        animation-delay: 2s;
        animation-duration: 8s;
    }

    .floating-shape:nth-child(3) {
        bottom: 20%;
        left: 20%;
        animation-delay: 4s;
        animation-duration: 7s;
    }

    .floating-shape:nth-child(4) {
        bottom: 10%;
        right: 10%;
        animation-delay: 1s;
        animation-duration: 9s;
    }

    .floating-shape:nth-child(5) {
        top: 50%;
        left: 5%;
        animation-delay: 3s;
        animation-duration: 5s;
    }

    .map-container {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-radius: 20px;
        overflow: hidden;
        position: relative;
    }

    .map-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(236, 72, 153, 0.1) 0%, rgba(245, 158, 11, 0.1) 100%);
        z-index: 1;
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .social-icon {
        transition: all 0.3s ease;
    }

    .social-icon:hover {
        transform: translateY(-5px) scale(1.05);
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        background: linear-gradient(135deg, #ec4899, #f472b6);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        font-weight: 600;
        text-align: center;
        white-space: nowrap;
        text-decoration: none;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .btn-primary:hover::before {
        left: 100%;
    }

    @media(max-width:768px) {
        .contact-bg {
            min-height: 60vh;
        }
    }

    .toast-fade-out {
        opacity: 0;
        transform: translateY(-20px);
        transition: opacity 0.5s ease-out, transform 0.5s ease-out;
    }
</style>

<?php if (!empty($success) && !isAdmin()): ?>
    <div id="successToast" class="fixed top-4 right-4 z-50 transition-all duration-500 ease-in-out">
        <div class="flex items-center p-3 text-green-700 bg-green-50 border border-green-200 rounded-lg shadow-md">
            <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="flex-1 text-sm font-medium">
                <?php echo $success; ?>
            </div>
            <button type="button" onclick="this.parentElement.remove()"
                class="ml-4 text-green-500 hover:text-green-700 p-1 rounded-md" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
<?php endif;
unset($_SESSION['successMessage']); ?>

<?php if (!empty($error) && !isAdmin()): ?>
    <div id="errorToast" class="fixed top-4 right-4 z-50 transition-all duration-500 ease-in-out">
        <div class="flex items-center p-3 text-red-700 bg-red-100 border border-red-200 rounded-lg shadow-md">
            <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="flex-1 text-sm font-medium">
                <?php echo $error; ?>
            </div>
            <button type="button" onclick="this.parentElement.remove()"
                class="ml-4 text-red-500 hover:text-red-700 p-1 rounded-md" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
<?php endif;
unset($_SESSION['errorMessage']); ?>

<section id="contact-info" class="py-8 pt-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Multiple Ways to
                Connect</span>
            <h2 class="font-playfair text-5xl font-bold text-gray-800 mt-2 mb-6">How to Reach Us</h2>
            <p class="font-light text-xl text-gray-600 max-w-3xl mx-auto">Choose the way that works best for you. We're
                committed to responding quickly and helping you with all your beauty needs.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="contact-card p-8 rounded-3xl shadow-md text-center animate-slide-in-left">
                <div
                    class="w-20 h-20 mx-auto mb-6 bg-primary-100 rounded-full flex items-center justify-center group-hover:bg-primary-200 transition-colors">
                    <svg class="w-10 h-10 text-primary-500" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M6.62 10.79c1.42 2.82 2.89 4.29 4.31 5.71l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.32.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                    </svg>
                </div>
                <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-3">Call Us</h3>
                <p class="text-gray-600 mb-4">Speak directly with our beauty experts</p>
                <a href="tel:+3331234567"
                    class="text-primary-500 font-semibold hover:text-primary-600 transition-colors">+92 333 1234567</a>
                <p class="text-sm text-gray-500 mt-2">Mon-Fri: 9AM-7PM<br>Sat-Sun: 10AM-5PM</p>
            </div>
            <div class="contact-card p-8 rounded-3xl shadow-md text-center animate-slide-in-left"
                style="animation-delay: 0.2s;">
                <div
                    class="w-20 h-20 mx-auto mb-6 bg-gold-100 rounded-full flex items-center justify-center group-hover:bg-gold-200 transition-colors">
                    <svg class="w-10 h-10 text-gold-500" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                    </svg>
                </div>
                <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-3">Email Us</h3>
                <p class="text-gray-600 mb-4">Send us your questions anytime</p>
                <a href="mailto:@illumoria.com"
                    class="text-gold-500 font-semibold hover:text-gold-600 transition-colors">illumoriapk@gmail.com</a>
                <p class="text-sm text-gray-500 mt-2">We respond within 24 hours</p>
            </div>
            <div class="contact-card p-8 rounded-3xl shadow-md text-center animate-slide-in-right"
                style="animation-delay: 0.4s;">
                <div
                    class="w-20 h-20 mx-auto mb-6 bg-blush-100 rounded-full flex items-center justify-center group-hover:bg-blush-200 transition-colors">
                    <svg class="w-10 h-10 text-blush-500" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                    </svg>
                </div>
                <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-3">Visit Us</h3>
                <p class="text-gray-600 mb-4">Come see our products in person</p>
                <address class="text-blush-500 font-semibold not-italic">Illumoria Beauty Store<br>Karachi, Pakistan
                </address>
                <p class="text-sm text-gray-500 mt-2">Flagship Store & Showroom</p>
            </div>
            <div class="contact-card p-8 rounded-3xl shadow-md text-center animate-slide-in-right"
                style="animation-delay: 0.6s;">
                <div
                    class="w-20 h-20 mx-auto mb-6 bg-purple-100 rounded-full flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                    <svg class="w-10 h-10 text-purple-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z" />
                    </svg>
                </div>
                <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-3">Live Chat</h3>
                <p class="text-gray-600 mb-4">Get instant help from our team</p>
                <button onclick="openChat()"
                    class="text-purple-500 font-semibold hover:text-purple-600 transition-colors">Start Chat
                    Now</button>
                <p class="text-sm text-gray-500 mt-2">Available during business hours</p>
            </div>
        </div>
    </div>
</section>

<section id="contact-form" class="py-8 bg-gradient-to-br from-primary-50 to-blush-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
            <div class="animate-slide-in-left">
                <div class="mb-8">
                    <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Send us a
                        Message</span>
                    <h2 class="font-playfair text-4xl font-bold text-gray-800 mt-2 mb-6">Let's Start a Conversation</h2>
                    <p class="font-light text-lg text-gray-600 leading-relaxed">Whether you need product
                        recommendations, have questions about an order, or want to share feedback, we're here to listen
                        and help. Fill out the form below and we'll get back to you soon.</p>
                </div>
                <form action="" method="POST" id="contactForm" class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="firstName" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user-circle text-primary-500 mr-2"></i>
                                First Name
                            </label>
                            <input type="text" id="firstName" name="firstName" required
                                class="form-input w-full px-4 py-3 rounded-xl focus:outline-none"
                                placeholder="Your first name" pattern="[A-Za-z\s]{3,}"
                                title="Please enter at least 3 letters.">
                        </div>
                        <div>
                            <label for="lastName" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user-circle text-primary-500 mr-2"></i>
                                Last Name
                            </label>
                            <input type="text" id="lastName" name="lastName" required
                                class="form-input w-full px-4 py-3 rounded-xl focus:outline-none"
                                placeholder="Your last name" pattern="[A-Za-z\s]{3,}"
                                title="Please enter at least 3 letters.">
                        </div>
                    </div>
                    <div>
                        <label for="email" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-envelope text-primary-500 mr-2"></i>
                            Email Address
                        </label>
                        <input type="email" id="email" name="email" required
                            class="form-input w-full px-4 py-3 rounded-xl focus:outline-none"
                            placeholder="email@example.com">
                    </div>
                    <div>
                        <label for="phone" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-phone-alt text-primary-500 mr-2"></i>
                            Cell Number
                        </label>
                        <input type="tel" id="phone" name="phone"
                            class="form-input w-full px-4 py-3 rounded-xl focus:outline-none"
                            placeholder="Your cell number" pattern="[0-9]{11}"
                            title="Please enter at least 11 numbers.">
                    </div>
                    <div>
                        <label for="subject" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag text-primary-500 mr-2"></i>
                            Subject
                        </label>
                        <select id="subject" name="subject" required
                            class="form-input w-full px-4 py-3 rounded-xl focus:outline-none">
                            <option value="">Select a topic...</option>
                            <option value="product-inquiry">Product Inquiry</option>
                            <option value="order-support">Order Support</option>
                            <option value="beauty-advice">Beauty Advice</option>
                            <option value="partnership">Partnership Opportunity</option>
                            <option value="feedback">Feedback & Reviews</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label for="message" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-comment-alt text-primary-500 mr-2"></i>
                            Message
                        </label>
                        <textarea id="message" name="message" rows="5" required
                            class="form-input w-full px-4 py-3 rounded-xl focus:outline-none resize-none"
                            placeholder="Tell us how we can help you..."></textarea>
                    </div>
                    <button type="submit" name="contact" id="contact"
                        class="btn-primary w-full text-white py-3 rounded-full font-semibold text-lg relative overflow-hidden">
                        <span class="relative z-10">Send Message</span>
                    </button>
                </form>
            </div>
            <div class="animate-slide-in-right">
                <div class="mb-8">
                    <h3 class="font-playfair text-3xl font-bold text-gray-800 mb-4">Find Our Flagship Store</h3>
                    <p class="font-light text-gray-600 leading-relaxed">Visit our beautiful flagship store in the heart
                        of the city. Experience our products firsthand, get personalized beauty consultations, and
                        discover your perfect look with our expert team.</p>
                </div>
                <div class="map-container h-80 flex items-center justify-center mb-8 relative">
                    <div class="text-center z-10 relative">
                        <div
                            class="w-20 h-20 bg-primary-500 rounded-full mx-auto mb-4 flex items-center justify-center animate-bounce-gentle">
                            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                            </svg>
                        </div>
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d331545.6142261787!2d67.15546194999999!3d25.193202399999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e06651d4bbf%3A0x9cf92f44555a0c23!2sKarachi!5e1!3m2!1sen!2s!4v1753386918626!5m2!1sen!2s"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-md">
                    <h4 class="font-playfair text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <svg class="w-6 h-6 text-primary-500 mr-3" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M16.2,16.2L11,13V7H12.5V12.2L17,14.9L16.2,16.2Z" />
                        </svg>
                        Store Hours
                    </h4>
                    <div class="space-y-2 text-gray-600">
                        <div class="flex justify-between">
                            <span>Monday - Friday</span>
                            <span class="font-semibold">9:00 AM - 7:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Saturday</span>
                            <span class="font-semibold">10:00 AM - 6:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Sunday</span>
                            <span class="font-semibold">11:00 AM - 5:00 PM</span>
                        </div>
                    </div>
                    <div class="mt-6 p-4 bg-primary-50 rounded-xl">
                        <p class="font-light text-sm text-primary-700 font-medium">Book a free beauty consultation! Call
                            ahead to reserve your spot with our makeup artists.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16">
            <div class="animate-fade-in-up">
                <div class="mb-8">
                    <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Stay Connected</span>
                    <h2 class="font-playfair text-4xl font-bold text-gray-800 mt-2 mb-6">Follow Our Journey</h2>
                    <p class="font-light text-lg text-gray-600 leading-relaxed">Join our vibrant community on social
                        media for daily beauty inspiration, tutorials, behind-the-scenes content, and exclusive offers.
                        Tag us in your Illumoria looks!</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="https://x.com"
                        class="social-icon bg-gradient-to-br from-primary-100 to-primary-200 p-6 rounded-2xl text-center group">
                        <svg class="w-8 h-8 text-primary-500 mx-auto mb-3 group-hover:scale-110 transition-transform"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.292 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.63 3.419-2.071 1.623-4.678 2.348-7.29 2.043 2.072 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                        </svg>
                        <span class="text-sm font-semibold text-gray-700">Twitter</span>
                    </a>
                    <a href="https://pinterest.com"
                        class="social-icon bg-gradient-to-br from-gold-100 to-gold-200 p-6 rounded-2xl text-center group">
                        <svg class="w-8 h-8 text-gold-500 mx-auto mb-3 group-hover:scale-110 transition-transform"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12.017 0C5.396.029.029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.62 1.65 1.775 1.65 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.097.118.112.221.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.736-1.378 0 0-.599 2.282-.744 2.84-.282 1.084-1.064 2.456-1.549 3.235C9.584 23.815 10.772 24 12.017 24c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001 12.017.001z" />
                        </svg>
                        <span class="text-sm font-semibold text-gray-700">Pinterest</span>
                    </a>
                    <a href="https://instagram.com"
                        class="social-icon bg-gradient-to-br from-blush-100 to-blush-200 p-6 rounded-2xl text-center group"
                        target="_blank" rel="noopener noreferrer">
                        <svg class="w-8 h-8 text-blush-500 mx-auto mb-3 group-hover:scale-110 transition-transform"
                            fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7.75 2A5.755 5.75 0 002 7.75v8.5A5.755 5.75 0 007.75 22h8.5A5.755 5.75 0 0022 16.25v-8.5A5.755 5.75 0 0016.25 2h-8.5Zm0 1.5h8.5c2.35 0 4.25 1.9 4.25 4.25v8.5c0 2.35-1.9 4.25-4.25 4.25h-8.5A4.25 4.25 0 013.5 16.25v-8.5C3.5 5.95 5.4 4 7.75 4Zm8.75 2a1 1 0 100 2 1 1 0 000-2ZM12 7a5 5 0 100 10 5 5 0 000-10Zm0 1.5a3.5 3.5 0 110 7 3.5 3.5 0 010-7Z" />
                        </svg>
                        <span class="text-sm font-semibold text-gray-700">Instagram</span>
                    </a>
                    <a href="https://youtube.com"
                        class="social-icon bg-gradient-to-br from-purple-100 to-purple-200 p-6 rounded-2xl text-center group">
                        <svg class="w-8 h-8 text-purple-500 mx-auto mb-3 group-hover:scale-110 transition-transform"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                        </svg>
                        <span class="text-sm font-semibold text-gray-700">YouTube</span>
                    </a>
                </div>
                <div class="mt-8 p-6 bg-gradient-to-r from-primary-50 to-blush-50 rounded-2xl">
                    <h4 class="font-playfair text-xl font-bold text-gray-800 mb-3">Join Our Newsletter</h4>
                    <p class="font-light text-gray-600 mb-4">Get exclusive beauty tips, early access to new products,
                        and special offers.</p>
                    <div class="flex gap-3">
                        <input type="email" placeholder="Enter your email"
                            class="flex-1 px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-primary-300">
                        <button
                            class="bg-primary-500 text-white px-6 py-3 rounded-xl hover:bg-primary-600 transition-colors font-semibold">Subscribe</button>
                    </div>
                </div>
            </div>
            <div class="animate-fade-in-up">
                <div class="mb-8">
                    <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Quick Answers</span>
                    <h2 class="font-playfair text-4xl font-bold text-gray-800 mt-2 mb-6">Frequently Asked Questions</h2>
                    <p class="font-light text-lg text-gray-600 leading-relaxed">Find answers to the most common
                        questions about our products, shipping, and services.</p>
                </div>
                <div class="space-y-4">
                    <div class="faq-item bg-white rounded-2xl shadow-md overflow-hidden">
                        <button onclick="toggleFAQ(1)"
                            class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors">
                            <span class="font-semibold text-gray-800">Do you offer gift wrapping?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" id="icon-1" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="answer-1" class="hidden px-6 pb-4">
                            <p class="font-light text-gray-600">Yes, we offer complimentary gift wrapping for all
                                orders. You can select the gift wrap option at checkout and even include a personalized
                                message.</p>
                        </div>
                    </div>
                    <div class="faq-item bg-white rounded-2xl shadow-md overflow-hidden">
                        <button onclick="toggleFAQ(2)"
                            class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors">
                            <span class="font-semibold text-gray-800">What is your return policy?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" id="icon-2" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="answer-2" class="hidden px-6 pb-4">
                            <p class="font-light text-gray-600">We offer a 30-day return policy for unopened products in
                                original packaging. Used or opened cosmetics can be returned within 14 days if you're
                                not satisfied. Contact our customer service for easy returns.</p>
                        </div>
                    </div>
                    <div class="faq-item bg-white rounded-2xl shadow-md overflow-hidden">
                        <button onclick="toggleFAQ(3)"
                            class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors">
                            <span class="font-semibold text-gray-800">Are your products cruelty-free?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" id="icon-3" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="answer-3" class="hidden px-6 pb-4">
                            <p class="font-light text-gray-600">Yes! All Illumoria products are 100% cruelty-free and
                                vegan-friendly. We never test on animals and work only with suppliers who share our
                                ethical values. We're certified by Leaping Bunny.</p>
                        </div>
                    </div>
                    <div class="faq-item bg-white rounded-2xl shadow-md overflow-hidden">
                        <button onclick="toggleFAQ(4)"
                            class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors">
                            <span class="font-semibold text-gray-800">Do you offer makeup consultations?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" id="icon-4" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="answer-4" class="hidden px-6 pb-4">
                            <p class="font-light text-gray-600">Absolutely! We offer free 30-minute beauty consultations
                                at our flagship store. You can also book virtual consultations online. Our expert makeup
                                artists will help you find your perfect look and recommend products for your skin type.
                            </p>
                        </div>
                    </div>
                    <div class="faq-item bg-white rounded-2xl shadow-md overflow-hidden">
                        <button onclick="toggleFAQ(5)"
                            class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors">
                            <span class="font-semibold text-gray-800">Are your skincare products suitable for sensitive
                                skin?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" id="icon-5" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="answer-5" class="hidden px-6 pb-4">
                            <p class="font-light text-gray-600">Most of our skincare line is formulated for all skin
                                types, including sensitive skin. Look for the 'sensitive-skin friendly' badge on each
                                product.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.getElementById('contactForm').addEventListener('submit', function (e) {
        const firstName = document.getElementById('firstName').value.trim();
        const lastName = document.getElementById('lastName').value.trim();
        const email = document.getElementById('email').value.trim();
        const subject = document.getElementById('subject').value.trim();
        const message = document.getElementById('message').value.trim();

        let errors = [];
        if (!firstName) errors.push("First name is required.");
        if (!lastName) errors.push("Last name is required.");
        if (!email || !/^\S+@\S+\.\S+$/.test(email)) errors.push("Valid email is required.");
        if (!subject) errors.push("Please select a subject.");
        if (!message) errors.push("Message cannot be empty.");

        if (errors.length > 0) {
            e.preventDefault(); // Stop submission
            alert(errors.join("\n"));
        } else {
            // All fields are valid, proceed with the button animation
            const contactButton = document.getElementById('contact');
            if (contactButton) {
                const originalText = contactButton.innerHTML;
                contactButton.innerHTML = '<span class="flex items-center justify-center"><svg class="animate-spin h-5 w-5 mr-3 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Sending...</span>';
                contactButton.style.transform = 'scale(0.98)';

                setTimeout(() => {
                    contactButton.style.transform = 'scale(1)';
                    contactButton.innerHTML = originalText;
                }, 5000);
            }
        }
    });

    function toggleFAQ(id) {
        const answer = document.getElementById(`answer-${id}`);
        const icon = document.getElementById(`icon-${id}`);
        if (answer.classList.contains('hidden')) {
            answer.classList.remove('hidden');
            icon.style.transform = 'rotate(180deg)';
        } else {
            answer.classList.add('hidden');
            icon.style.transform = 'rotate(0deg)';
        }
    }

    function openChat() {
        alert('Live chat feature would open here! For now, please use our contact form or call us directly.');
    }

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

    document.querySelectorAll('.animate-fade-in-up, .animate-slide-in-left, .animate-slide-in-right, .contact-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        observer.observe(el);
    });

    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax = document.querySelectorAll('.floating-shape');
        const speed = 0.3;
        parallax.forEach((element, index) => {
            const yPos = -(scrolled * speed * (index + 1) * 0.1);
            element.style.transform = `translateY(${yPos}px)`;
        });
    });

    // Newsletter subscription
    document.querySelector('.flex.gap-3 button').addEventListener('click', function (e) {
        e.preventDefault();
        const emailInput = this.previousElementSibling;
        const email = emailInput.value;
        if (email && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            this.textContent = 'Subscribed!';
            this.style.background = '#10b981';
            emailInput.value = '';
            setTimeout(() => {
                this.textContent = 'Subscribe';
                this.style.background = '';
            }, 3000);
        } else {
            this.textContent = 'Invalid Email';
            this.style.background = '#ef4444';
            setTimeout(() => {
                this.textContent = 'Subscribe';
                this.style.background = '';
            }, 3000);
        }
    });

    // Add loading animation
    window.addEventListener('load', () => {
        document.body.classList.add('loaded');
    });

    document.addEventListener('DOMContentLoaded', function () {
        function hideToast(toastElement) {
            if (toastElement) {
                toastElement.classList.add('toast-fade-out');
                setTimeout(() => {
                    toastElement.style.display = 'none';
                }, 3000);
            }
        }

        function setupToast(toastId) {
            const toastElement = document.getElementById(toastId);
            if (toastElement) {
                setTimeout(() => {
                    hideToast(toastElement);
                }, 3000);
                const closeButton = toastElement.querySelector('button');
                if (closeButton) {
                    closeButton.addEventListener('click', () => {
                        hideToast(toastElement);
                    });
                }
            }
        }
        setupToast('successToast');
        setupToast('errorToast');
    });
</script>

<?php require_once 'includes/footer.php'; ?>