<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Forbidden</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="min-h-screen flex flex-col items-center justify-center px-4">
        <div class="max-w-md text-center">
            <!-- Error Code -->
            <div class="mb-8">
                <h1 class="text-9xl font-bold text-red-600">403</h1>
                <p class="text-2xl font-semibold text-gray-900 mt-4">Access Forbidden</p>
            </div>

            <!-- Error Message -->
            <p class="text-gray-600 text-lg mb-8">
                You don't have permission to access this page. Please check your account credentials or contact an administrator.
            </p>

            <!-- Error Icon -->
            <div class="mb-8">
                <svg class="w-32 h-32 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <a href="{{ auth()->check() ? url('/') : route('customer.login') }}" class="block w-full py-3 px-6 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition-all duration-200 transform hover:scale-105">
                    {{ auth()->check() ? 'Go to Home' : 'Go to Login' }}
                </a>
                <a href="javascript:history.back()" class="block w-full py-3 px-6 bg-gray-300 hover:bg-gray-400 text-gray-900 font-semibold rounded-lg transition-all duration-200">
                    Go Back
                </a>
            </div>

            <!-- Help Text -->
            <p class="text-gray-500 text-sm mt-8">
                Need help? <a href="mailto:support@vendora.com" class="text-indigo-600 hover:text-indigo-700 font-semibold">Contact support</a>.
            </p>
        </div>
    </div>
</body>
</html>
