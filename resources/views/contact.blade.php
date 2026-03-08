<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-blue-600">MyApp</h1>
            <ul class="flex gap-6">
                <li><a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600">Home</a></li>
                <li><a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600">About</a></li>
                <li><a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 font-semibold">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="bg-blue-600 text-white py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold">Contact Us</h1>
            <p class="text-blue-100 mt-2">Get in touch with our team</p>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div>
                <h2 class="text-2xl font-bold mb-6">Send us a Message</h2>
                <form class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Name</label>
                        <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500" placeholder="Your name">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500" placeholder="Your email">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Subject</label>
                        <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500" placeholder="Subject">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Message</label>
                        <textarea rows="5" class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500" placeholder="Your message"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded font-semibold hover:bg-blue-700 transition">
                        Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Information -->
            <div>
                <h2 class="text-2xl font-bold mb-6">Contact Information</h2>
                
                <div class="space-y-6">
                    <div>
                        <h3 class="font-bold text-gray-800 mb-2">📍 Address</h3>
                        <p class="text-gray-600">123 Main Street<br>Your City, State 12345<br>Your Country</p>
                    </div>

                    <div>
                        <h3 class="font-bold text-gray-800 mb-2">📞 Phone</h3>
                        <p class="text-gray-600"><a href="tel:+1234567890" class="text-blue-600 hover:underline">+1 (234) 567-890</a></p>
                    </div>

                    <div>
                        <h3 class="font-bold text-gray-800 mb-2">✉️ Email</h3>
                        <p class="text-gray-600"><a href="mailto:info@example.com" class="text-blue-600 hover:underline">info@example.com</a></p>
                    </div>

                    <div>
                        <h3 class="font-bold text-gray-800 mb-2">🕒 Business Hours</h3>
                        <p class="text-gray-600">
                            Monday - Friday: 9:00 AM - 6:00 PM<br>
                            Saturday: 10:00 AM - 4:00 PM<br>
                            Sunday: Closed
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2026 MyApp. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
