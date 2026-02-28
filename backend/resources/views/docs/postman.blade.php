<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .method-get {
            background: #61affe;
        }

        .method-post {
            background: #49cc90;
        }

        .method-put {
            background: #fca130;
        }

        .method-delete {
            background: #f93e3e;
        }

        .endpoint-card:hover {
            transform: translateY(-2px);
        }

        .endpoint-card {
            transition: all 0.2s ease;
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center space-x-4">
                        <h1 class="text-2xl font-bold text-gray-900">📦 Postman Collection</h1>
                        <span class="text-sm text-gray-500">Laravel Blog API</span>
                    </div>
                    <div class="flex space-x-4">
                        <a href="/docs"
                            class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                            📚 Documentation
                        </a>
                        <a href="/api"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            🚀 API Base
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Collection Info -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $collection['info']['name'] }}</h2>
                        <p class="text-gray-600 mt-2">{{ $collection['info']['description'] }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-gray-500">Base URL</div>
                        <div class="font-mono text-sm bg-gray-100 px-2 py-1 rounded">
                            {{ $collection['variable'][0]['value'] }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="text-blue-800 font-semibold">🔐 Authentication</div>
                        <div class="text-blue-600 text-sm mt-1">Laravel Sanctum Bearer Token</div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <div class="text-green-800 font-semibold">📊 {{ count($collection['item']) }} Endpoints</div>
                        <div class="text-green-600 text-sm mt-1">Complete API coverage</div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <div class="text-purple-800 font-semibold">🚀 Ready to Import</div>
                        <div class="text-purple-600 text-sm mt-1">One-click setup</div>
                    </div>
                </div>
            </div>

            <!-- Endpoints -->
            <div class="space-y-8">
                @foreach ($collection['item'] as $folder)
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">{{ $folder['name'] }}</h3>
                        <p class="text-gray-600 mb-6">{{ $folder['description'] }}</p>

                        <div class="space-y-4">
                            @foreach ($folder['item'] as $endpoint)
                                @php
                                    $uniqueId = uniqid();
                                @endphp
                                <div class="endpoint-card border rounded-lg p-4 hover:shadow-md">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <span
                                                class="method-{{ strtolower($endpoint['request']['method']) }} text-white px-3 py-1 rounded text-sm font-bold">
                                                {{ $endpoint['request']['method'] }}
                                            </span>
                                            <div>
                                                <div class="font-mono text-sm font-semibold">
                                                    {{ $endpoint['request']['url']['path'][0] }}</div>
                                                <div class="text-gray-500 text-sm">
                                                    {{ $endpoint['request']['description'] }}</div>
                                            </div>
                                        </div>
                                        @if (isset($endpoint['request']['body']))
                                            <button onclick="toggleBody('body-{{ $uniqueId }}')"
                                                class="text-blue-600 hover:text-blue-800 text-sm">
                                                📄 View Body
                                            </button>
                                        @endif
                                    </div>

                                    @if (isset($endpoint['request']['body']))
                                        <div id="body-{{ $uniqueId }}" class="hidden mt-4">
                                            <div class="bg-gray-50 p-3 rounded">
                                                <div class="text-sm font-semibold text-gray-700 mb-2">Request Body:
                                                </div>
                                                <pre class="bg-gray-800 text-gray-100 p-3 rounded text-sm overflow-x-auto"><code>{{ json_encode(json_decode($endpoint['request']['body']['raw']), JSON_PRETTY_PRINT) }}</code></pre>
                                            </div>
                                        </div>
                                    @endif

                                    @if (isset($endpoint['request']['header']))
                                        <div class="mt-3">
                                            <div class="text-sm font-semibold text-gray-700 mb-2">Headers:</div>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach ($endpoint['request']['header'] as $header)
                                                    <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                                        {{ $header['key'] }}: {{ $header['value'] }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Import Instructions -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mt-8">
                <h3 class="text-lg font-bold text-blue-900 mb-3">📥 How to Import</h3>
                <ol class="list-decimal list-inside space-y-2 text-blue-800">
                    <li>Open Postman desktop application</li>
                    <li>Click "Import" in the top left corner</li>
                    <li>Select "File" tab and choose the collection file</li>
                    <li>Navigate to <code
                            class="bg-blue-100 px-1 rounded">docs/Laravel-Blog-API.postman_collection.json</code></li>
                    <li>Click "Import" to load all endpoints</li>
                    <li>Start with the "Login" endpoint to get your authentication token</li>
                </ol>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex justify-between items-center">
                    <div class="text-sm text-gray-500">
                        Laravel Blog API - Postman Collection
                    </div>
                    <div class="flex space-x-6">
                        <a href="/docs" class="text-gray-500 hover:text-gray-700">Docs</a>
                        <a href="/docs/postman" class="text-gray-500 hover:text-gray-700">Postman</a>
                        <a href="/api" class="text-gray-500 hover:text-gray-700">API</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script>
        function toggleBody(elementId) {
            const element = document.getElementById(elementId);
            element.classList.toggle('hidden');
        }

        // Copy endpoint URLs
        document.querySelectorAll('.endpoint-card').forEach(card => {
            card.addEventListener('click', function(e) {
                if (e.target.tagName !== 'BUTTON' && !e.target.closest('button')) {
                    const method = this.querySelector('[class*="method-"]').textContent.trim();
                    const path = this.querySelector('.font-mono').textContent.trim();
                    const baseUrl = '{{ $collection['variable'][0]['value'] }}';
                    const fullUrl = `${baseUrl}${path}`;

                    navigator.clipboard.writeText(`${method} ${fullUrl}`).then(() => {
                        const originalBg = this.style.backgroundColor;
                        this.style.backgroundColor = '#10b981';
                        setTimeout(() => {
                            this.style.backgroundColor = originalBg;
                        }, 200);
                    });
                }
            });
        });
    </script>
</body>

</html>
