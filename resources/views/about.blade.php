<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-blue-600">MyApp</h1>
            <ul class="flex gap-6">
                <li><a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600">Home</a></li>
                <li><a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 font-semibold">About</a></li>
                <li><a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="bg-blue-600 text-white py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold">About Us</h1>
            <p class="text-blue-100 mt-2">Learn more about our mission and values</p>
        </div>
    </div>

    <!-- Content -->
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-3xl mx-auto">
            <section class="mb-12">
                <h2 class="text-3xl font-bold mb-4">Our Mission</h2>
                <p class="text-gray-700 leading-relaxed mb-4">
                    We are dedicated to building modern, efficient web applications that empower businesses and individuals to achieve their goals. Our team combines expertise in Laravel backend development with beautiful Tailwind CSS frontend design.
                </p>
            </section>

            <section class="mb-12">
                <h2 class="text-3xl font-bold mb-4">Our Values</h2>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <span class="text-blue-600 font-bold mr-4">✓</span>
                        <div>
                            <h3 class="font-bold text-gray-800">Quality</h3>
                            <p class="text-gray-600">We prioritize code quality and best practices</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <span class="text-blue-600 font-bold mr-4">✓</span>
                        <div>
                            <h3 class="font-bold text-gray-800">Innovation</h3>
                            <p class="text-gray-600">We embrace new technologies and approaches</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <span class="text-blue-600 font-bold mr-4">✓</span>
                        <div>
                            <h3 class="font-bold text-gray-800">Collaboration</h3>
                            <p class="text-gray-600">We work together to achieve great results</p>
                        </div>
                    </li>
                </ul>
            </section>

            <section>
                <h2 class="text-3xl font-bold mb-4">Our Team</h2>
                <p class="text-gray-700 leading-relaxed">
                    Our experienced team of developers and designers are passionate about creating exceptional web experiences. With years of experience in the Laravel ecosystem and modern web technologies, we're equipped to handle projects of any size.
                </p>
            </section>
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
