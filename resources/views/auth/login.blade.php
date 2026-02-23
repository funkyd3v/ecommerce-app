<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LuxeStore | Secure Access</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2D3436',
                        secondary: '#636E72',
                        accent: '#AD8B73',
                        surface: '#F9F7F2',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        .login-gradient {
            background: linear-gradient(135deg, rgba(45, 52, 54, 0.02) 0%, rgba(173, 139, 115, 0.05) 100%);
        }
        .sso-button {
            transition: all 0.3s ease;
        }
        .sso-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -6px rgba(173, 139, 115, 0.25);
        }
        .image-overlay {
            background: linear-gradient(to bottom, rgba(45, 52, 54, 0.15), rgba(45, 52, 54, 0.85));
        }
    </style>
</head>
<body class="bg-surface text-primary font-sans antialiased min-h-screen flex items-center justify-center">

    <div class="w-full min-h-screen flex flex-col md:flex-row overflow-hidden bg-white">
        
        <!-- Left Side: Visual/Brand (hidden on mobile) -->
        <div class="hidden md:flex md:w-1/2 lg:w-3/5 relative overflow-hidden bg-primary">
            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&q=80&w=1200" 
                 alt="Luxury Interior" 
                 class="absolute inset-0 w-full h-full object-cover opacity-70">
            <div class="absolute inset-0 image-overlay"></div>
            
            <div class="relative z-10 flex flex-col justify-between p-16 w-full text-white">
                <div>
                    <span class="text-2xl font-bold tracking-tighter uppercase italic">Luxe<span class="text-accent">Store</span></span>
                </div>
                
                <div class="max-w-md">
                    <h1 class="text-5xl font-bold leading-tight mb-6">Welcome to <br><span class="text-accent italic font-light">Elegant</span> Shopping.</h1>
                    <p class="text-gray-200 text-lg leading-relaxed">Sign in securely with your organization account to access your personalized dashboard.</p>
                </div>
                
                <div class="flex items-center space-x-6">
                    <p class="text-sm text-gray-300 opacity-90">Powered by enterprise-grade SSO</p>
                </div>
            </div>
        </div>

        <!-- Right Side: SSO Login -->
        <div class="w-full md:w-1/2 lg:w-2/5 flex flex-col justify-center items-center p-8 sm:p-12 lg:p-20 login-gradient">
            
            <!-- Mobile Logo -->
            <div class="md:hidden mb-10">
                <span class="text-3xl font-bold tracking-tighter uppercase italic">Luxe<span class="text-accent">Store</span></span>
            </div>

            <div class="w-full max-w-md space-y-12">
                <!-- Header -->
                <div class="text-center md:text-left space-y-3">
                    <h2 class="text-4xl font-extrabold tracking-tight text-primary">Sign In</h2>
                    <p class="text-secondary text-base">Use your SSO account to continue</p>
                </div>

                <!-- Single SSO Button -->
                <div>
                    <a href="{{ route('auth.keycloak.redirect') }}"
                       class="sso-button flex items-center justify-center space-x-4 w-full bg-primary text-white py-4 rounded-2xl font-semibold text-lg shadow-lg hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.88-11.71L10 14.17l-1.88-1.88a.9959.9959 0 00-1.41 0c-.39.39-.39 1.02 0 1.41l2.59 2.59c.39.39 1.02.39 1.41 0L17.3 9.7c.39-.39.39-1.02 0-1.41-.39-.39-1.03-.39-1.42 0z"/>
                        </svg>
                        <span>Login with SSO</span>
                    </a>
                </div>

                <!-- Security & Links -->
                <div class="text-center space-y-6">
                    <p class="text-xs text-secondary leading-relaxed px-4">
                        This is a secure enterprise login. Your credentials are never stored locally.
                        By signing in, you agree to our 
                        <a href="#" class="text-accent font-medium hover:underline">Terms</a> and 
                        <a href="#" class="text-accent font-medium hover:underline">Privacy Policy</a>.
                    </p>

                    <a href="/" class="inline-flex items-center text-sm font-medium text-accent hover:text-primary transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to LuxeStore
                    </a>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-auto pt-12 text-center">
                <p class="text-xs text-gray-400 uppercase tracking-wider">&copy; 2026 LuxeStore • Secured by Keycloak SSO</p>
            </div>
        </div>
    </div>

</body>
</html>