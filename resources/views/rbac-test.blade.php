<!DOCTYPE html>
<html>
<head>
    <title>RBAC Diagnostic Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold mb-6 text-gray-800">RBAC Diagnostic Test</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Admin Test -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-blue-600 mb-4">Admin Access Test</h2>
                <p class="text-gray-600 mb-4">Click below to test admin access. If RBAC is working correctly:</p>
                <ul class="list-disc list-inside mb-4 text-gray-600 space-y-2">
                    <li>If logged in as <strong>admin</strong>: Should see admin data</li>
                    <li>If logged in as <strong>vendor</strong>: Should redirect to vendor login</li>
                    <li>If <strong>not logged in</strong>: Should redirect to admin login</li>
                </ul>
                <button onclick="testAdmin()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Test Admin Endpoint
                </button>
                <div id="admin-result" class="mt-4 hidden bg-blue-50 border border-blue-200 rounded p-4">
                    <pre id="admin-output" class="text-sm overflow-auto max-h-64"></pre>
                </div>
            </div>

            <!-- Vendor Test -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-purple-600 mb-4">Vendor Access Test</h2>
                <p class="text-gray-600 mb-4">Click below to test vendor access. If RBAC is working correctly:</p>
                <ul class="list-disc list-inside mb-4 text-gray-600 space-y-2">
                    <li>If logged in as <strong>vendor</strong>: Should see vendor data</li>
                    <li>If logged in as <strong>admin</strong>: Should redirect to admin login</li>
                    <li>If <strong>not logged in</strong>: Should redirect to vendor login</li>
                </ul>
                <button onclick="testVendor()" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                    Test Vendor Endpoint
                </button>
                <div id="vendor-result" class="mt-4 hidden bg-purple-50 border border-purple-200 rounded p-4">
                    <pre id="vendor-output" class="text-sm overflow-auto max-h-64"></pre>
                </div>
            </div>
        </div>

        <!-- Current Session Info -->
        <div class="bg-white rounded-lg shadow-lg p-6 mt-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Current Session Info</h2>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-gray-600 text-sm">Admin Authenticated</p>
                    <p class="text-2xl font-bold text-gray-800">{{ auth()->guard('admin')->check() ? '✓ Yes' : '✗ No' }}</p>
                    @if(auth()->guard('admin')->check())
                        <p class="text-gray-600 text-sm mt-2">{{ auth()->guard('admin')->user()->name }}</p>
                    @endif
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-gray-600 text-sm">Vendor Authenticated</p>
                    <p class="text-2xl font-bold text-gray-800">{{ auth()->guard('vendor')->check() ? '✓ Yes' : '✗ No' }}</p>
                    @if(auth()->guard('vendor')->check())
                        <p class="text-gray-600 text-sm mt-2">{{ auth()->guard('vendor')->user()->business_name }}</p>
                    @endif
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-gray-600 text-sm">Web User Authenticated</p>
                    <p class="text-2xl font-bold text-gray-800">{{ auth()->check() ? '✓ Yes' : '✗ No' }}</p>
                    @if(auth()->check())
                        <p class="text-gray-600 text-sm mt-2">{{ auth()->user()->name }}</p>
                    @endif
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-gray-600 text-sm">Session ID</p>
                    <p class="text-xs font-mono text-gray-600">{{ session()->getId() }}</p>
                </div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mt-6">
            <h3 class="text-lg font-bold text-blue-800 mb-2">Test Instructions</h3>
            <ol class="list-decimal list-inside text-blue-700 space-y-2">
                <li>First check "Current Session Info" to see who's logged in</li>
                <li>Click "Test Admin Endpoint" - note the result and HTTP status</li>
                <li>Click "Test Vendor Endpoint" - note the result and HTTP status</li>
                <li>Check the logs at <code class="bg-white px-2 py-1 rounded">storage/logs/laravel.log</code> for detailed debug info</li>
                <li>If redirects are happening, that's RBAC working correctly!</li>
            </ol>
        </div>
    </div>

    <script>
        async function testAdmin() {
            const resultDiv = document.getElementById('admin-result');
            const output = document.getElementById('admin-output');
            
            try {
                const response = await fetch('/admin/test-rbac');
                const contentType = response.headers.get('content-type');
                let data;
                
                if (contentType && contentType.includes('application/json')) {
                    data = await response.json();
                } else {
                    // Redirected - show redirect info
                    data = {
                        status: 'redirect',
                        statusCode: response.status,
                        url: response.url,
                        message: 'Request was redirected (RBAC working correctly if redirected to login)',
                    };
                }
                
                output.textContent = JSON.stringify(data, null, 2) + '\n\nHTTP Status: ' + response.status;
                resultDiv.classList.remove('hidden');
            } catch (error) {
                output.textContent = 'Error: ' + error.message + '\n\nCheck browser console for details.';
                resultDiv.classList.remove('hidden');
            }
        }

        async function testVendor() {
            const resultDiv = document.getElementById('vendor-result');
            const output = document.getElementById('vendor-output');
            
            try {
                const response = await fetch('/vendor/test-rbac');
                const contentType = response.headers.get('content-type');
                let data;
                
                if (contentType && contentType.includes('application/json')) {
                    data = await response.json();
                } else {
                    // Redirected - show redirect info
                    data = {
                        status: 'redirect',
                        statusCode: response.status,
                        url: response.url,
                        message: 'Request was redirected (RBAC working correctly if redirected to login)',
                    };
                }
                
                output.textContent = JSON.stringify(data, null, 2) + '\n\nHTTP Status: ' + response.status;
                resultDiv.classList.remove('hidden');
            } catch (error) {
                output.textContent = 'Error: ' + error.message + '\n\nCheck browser console for details.';
                resultDiv.classList.remove('hidden');
            }
        }
    </script>
</body>
</html>
