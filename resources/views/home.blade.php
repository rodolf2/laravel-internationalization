<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-blue-600">MyApp</h1>
            <ul class="flex items-center gap-6">
                <li><a href="{{ route('home') }}"
                        class="text-gray-700 hover:text-blue-600 font-semibold">{{ __('Home') }}</a></li>
                <li><a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600">{{ __('About') }}</a></li>
                <li><a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600">{{ __('Contact') }}</a>
                </li>
                <li class="border-l pl-6 flex gap-3">
                    <a href="{{ route('language.switch', 'en') }}"
                        class="{{ App::getLocale() === 'en' ? 'font-bold text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">EN</a>
                    <a href="{{ route('language.switch', 'tl') }}"
                        class="{{ App::getLocale() === 'tl' ? 'font-bold text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">TL</a>
                    <a href="{{ route('language.switch', 'ceb') }}"
                        class="{{ App::getLocale() === 'ceb' ? 'font-bold text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">CEB</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-linear-to-r from-blue-500 to-blue-700 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4">{{ __('Welcome to MyApp') }}</h1>
            <p class="text-xl mb-8">{{ __('Build amazing web applications with Laravel and Tailwind CSS') }}</p>
            <a href="{{ route('about') }}"
                class="bg-white text-blue-600 px-6 py-3 rounded font-semibold hover:bg-gray-100">{{ __('Learn More') }}</a>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-center mb-12">{{ __('Features') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-4xl mb-4">⚡</div>
                <h3 class="text-xl font-bold mb-2">{{ __('Fast') }}</h3>
                <p class="text-gray-600">{{ __('Lightning-fast performance powered by Laravel and Tailwind CSS') }}</p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-4xl mb-4">🔒</div>
                <h3 class="text-xl font-bold mb-2">{{ __('Secure') }}</h3>
                <p class="text-gray-600">{{ __('Built-in security features to protect your data') }}</p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-4xl mb-4">📱</div>
                <h3 class="text-xl font-bold mb-2">{{ __('Responsive') }}</h3>
                <p class="text-gray-600">{{ __('Works perfectly on desktop, tablet, and mobile devices') }}</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2026 MyApp. {{ __('All rights reserved.') }}</p>
        </div>
    </footer>
</body>

</html>