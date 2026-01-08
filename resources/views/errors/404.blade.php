<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="min-h-screen flex flex-col items-center justify-center px-4">
        <div class="max-w-md text-center">
            <!-- Error Code -->
            <div class="mb-8">
                <h1 class="text-9xl font-bold text-indigo-600">404</h1>
                <p class="text-2xl font-semibold text-gray-900 mt-4">Page Not Found</p>
            </div>

            <!-- Error Message -->
            <p class="text-gray-600 text-lg mb-8">
                Sorry, the page you're looking for doesn't exist or has been moved. Please check the URL and try again.
            </p>

            <!-- Error Icon -->
            <div class="mb-8">
                <svg class="w-32 h-32 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <a href="{{ url('/') }}" class="block w-full py-3 px-6 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105">
                    Go to Home
                </a>
                <a href="javascript:history.back()" class="block w-full py-3 px-6 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold rounded-lg transition-all duration-200">
                    Go Back
                </a>
            </div>

            <!-- Help Text -->
            <p class="text-gray-500 text-sm mt-8">
                If you think this is a mistake, please <a href="mailto:support@vendora.com" class="text-indigo-600 hover:text-indigo-700 font-semibold">contact support</a>.
            </p>
        </div>
    </div>
</body>
</html>
