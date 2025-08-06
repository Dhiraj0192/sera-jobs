<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tailwind CSS Test</title>
    <link rel="stylesheet" href="{{ asset('css/tailwind.css') }}">
</head>
<body>
    <div class="min-h-screen bg-gray-100 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-8">
                    Tailwind CSS is <span class="text-gradient">Working!</span>
                </h1>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-xl font-semibold mb-2">Custom Components</h3>
                            <p class="text-gray-600">Using custom card component</p>
                            <button class="btn btn-primary mt-4">Primary Button</button>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-xl font-semibold mb-2">Tailwind Classes</h3>
                        <p class="text-gray-600">Using raw Tailwind utilities</p>
                        <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded mt-4 transition-colors duration-200">
                            Tailwind Button
                        </button>
                    </div>
                    
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-xl font-semibold mb-2">Responsive Design</h3>
                            <p class="text-gray-600">Mobile-first responsive</p>
                            <button class="btn btn-success mt-4">Success Button</button>
                        </div>
                    </div>
                </div>

                <div class="mt-12">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">More Examples</h2>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Form Example -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="text-lg font-semibold">Form Components</h3>
                            </div>
                            <div class="card-body">
                                <div class="space-y-4">
                                    <div>
                                        <label class="form-label">Email Address</label>
                                        <input type="email" class="form-input" placeholder="Enter your email">
                                    </div>
                                    <div>
                                        <label class="form-label">Message</label>
                                        <textarea class="form-input" rows="3" placeholder="Your message"></textarea>
                                    </div>
                                    <button class="btn btn-primary w-full">Send Message</button>
                                </div>
                            </div>
                        </div>

                        <!-- Alert Examples -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="text-lg font-semibold">Alert Styles</h3>
                            </div>
                            <div class="card-body space-y-4">
                                <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg">
                                    <strong>Info:</strong> This is an info message.
                                </div>
                                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                                    <strong>Success:</strong> Operation completed successfully.
                                </div>
                                <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg">
                                    <strong>Warning:</strong> Please check your input.
                                </div>
                                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                                    <strong>Error:</strong> Something went wrong.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <a href="{{ route('homepage') }}" class="btn btn-outline">
                        ← Back to Homepage
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>