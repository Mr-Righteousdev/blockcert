<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AcadChain - Blockchain-powered certificate verification for African universities. Instant, tamper-proof, and trusted by employers worldwide.">
    <title>AcadChain - Blockchain Certificate Verification</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); }
            50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.6); }
        }
        @keyframes slide-up {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fade-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-pulse-glow { animation: pulse-glow 2s ease-in-out infinite; }
        .animate-slide-up { animation: slide-up 0.8s ease-out forwards; }
        .animate-fade-in { animation: fade-in 1s ease-out forwards; }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-gradient {
            background: radial-gradient(circle at 0% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 100% 50%, rgba(139, 92, 246, 0.1) 0%, transparent 50%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="font-['Inter'] bg-white">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-link text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">AcadChain</span>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-gray-600 hover:text-gray-900 transition">Features</a>
                    <a href="#how-it-works" class="text-gray-600 hover:text-gray-900 transition">How It Works</a>
                    <a href="#institutions" class="text-gray-600 hover:text-gray-900 transition">Institutions</a>
                    <a href="#faq" class="text-gray-600 hover:text-gray-900 transition">FAQ</a>
                </div>

                <!-- CTA Buttons -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex text-gray-700 hover:text-gray-900 font-medium transition">
                        Sign In
                    </a>
                    <a href="#verify" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-5 py-2 rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                        Verify Certificate
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-24 pb-16 px-4 sm:px-6 lg:px-8 hero-gradient">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Column - Text -->
                <div class="text-center lg:text-left animate-slide-up">
                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-sm font-medium mb-6">
                        <span class="relative flex h-2 w-2 mr-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                        </span>
                        Trusted by 50+ African Universities
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                        Certificate Verification
                        <span class="gradient-text">Powered by Blockchain</span>
                    </h1>

                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Instant, tamper-proof academic credential verification for African universities.
                        No more fake certificates. Trusted by employers worldwide.
                    </p>

                    <!-- Verification Form -->
                    <div class="max-w-md mx-auto lg:mx-0 mb-8" id="verify">
                        <form action="" method="GET" class="flex flex-col sm:flex-row gap-3">
                            <input
                                type="text"
                                name="hash"
                                placeholder="Paste certificate hash or scan QR code"
                                class="flex-1 px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                                required
                            >
                            <button type="submit" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-200">
                                <i class="fas fa-search mr-2"></i>Verify Now
                            </button>
                        </form>
                    </div>

                    <!-- Trust Indicators -->
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-6">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-shield-alt text-green-500"></i>
                            <span class="text-sm text-gray-600">Military-grade encryption</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-clock text-blue-500"></i>
                            <span class="text-sm text-gray-600">Instant verification</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-globe text-purple-500"></i>
                            <span class="text-sm text-gray-600">Pan-African network</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Visual -->
                <div class="relative animate-float">
                    <div class="relative z-10">
                        <!-- Main Certificate Card -->
                        <div class="bg-white rounded-2xl shadow-2xl p-6 border border-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-2">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-graduation-cap text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">Sample Certificate</h3>
                                        <p class="text-xs text-gray-500">St. Lawrence University</p>
                                    </div>
                                </div>
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                    <i class="fas fa-check-circle mr-1"></i>Verified
                                </span>
                            </div>

                            <div class="border-2 border-dashed border-gray-200 rounded-lg p-4 mb-4">
                                <div class="space-y-2">
                                    <div class="h-2 bg-gray-200 rounded w-3/4"></div>
                                    <div class="h-2 bg-gray-200 rounded w-1/2"></div>
                                    <div class="h-2 bg-gray-200 rounded w-2/3"></div>
                                </div>

                                <!-- QR Code Simulation -->
                                <div class="flex justify-center mt-4">
                                    <div class="bg-gray-100 p-3 rounded-lg">
                                        <div class="grid grid-cols-8 gap-1">
                                            @for($i = 0; $i < 64; $i++)
                                                <div class="w-4 h-4 {{ rand(0,1) ? 'bg-gray-800' : 'bg-gray-300' }} rounded-sm"></div>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-3 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs text-gray-600">Certificate Hash</p>
                                        <p class="text-xs font-mono text-gray-900">a7f3...b92e</p>
                                    </div>
                                    <i class="fas fa-copy text-gray-400 hover:text-gray-600 cursor-pointer"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Cards -->
                        <div class="absolute -top-4 -right-4 bg-white rounded-xl shadow-lg p-3 animate-pulse-glow">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-check text-green-600 text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-900">12,450+</p>
                                    <p class="text-xs text-gray-500">Certificates Verified</p>
                                </div>
                            </div>
                        </div>

                        <div class="absolute -bottom-4 -left-4 bg-white rounded-xl shadow-lg p-3">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-building text-blue-600 text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-900">50+</p>
                                    <p class="text-xs text-gray-500">Partner Institutions</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave Divider -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                <path fill="#f9fafb" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            </svg>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                    Why Choose <span class="gradient-text">AcadChain</span>?
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Built for African universities, trusted by employers globally.
                    Our blockchain technology ensures certificates can never be forged.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Tamper-Proof</h3>
                    <p class="text-gray-600">
                        Each certificate is cryptographically sealed using SHA-256 hashing. Any alteration invalidates the certificate immediately.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-bolt text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Instant Verification</h3>
                    <p class="text-gray-600">
                        Verify any certificate in seconds by scanning a QR code or entering the hash. No waiting, no paperwork.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-users-cog text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Multi-Sig Security</h3>
                    <p class="text-gray-600">
                        Certificates require approval from multiple authorized signers before issuance. No single person can issue fraudulent certificates.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-history text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Audit Trail</h3>
                    <p class="text-gray-600">
                        Every verification, issuance, and approval is permanently logged. Full transparency and accountability.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                    How <span class="gradient-text">AcadChain</span> Works
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Three simple steps to secure, verifiable certificates
                </p>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="text-center">
                    <div class="relative mb-8">
                        <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-upload text-white text-2xl"></i>
                        </div>
                        <div class="hidden lg:block absolute top-10 left-full w-full h-0.5 bg-gradient-to-r from-blue-300 to-purple-300"></div>
                        <div class="absolute -top-2 -left-2 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="text-blue-600 font-bold">1</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Issue Certificates</h3>
                    <p class="text-gray-600">
                        Universities upload graduate data in bulk. The system generates unique cryptographic hashes and QR codes for each certificate.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="text-center">
                    <div class="relative mb-8">
                        <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-check-double text-white text-2xl"></i>
                        </div>
                        <div class="hidden lg:block absolute top-10 left-full w-full h-0.5 bg-gradient-to-r from-purple-300 to-pink-300"></div>
                        <div class="absolute -top-2 -left-2 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                            <span class="text-purple-600 font-bold">2</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Multi-Signature Approval</h3>
                    <p class="text-gray-600">
                        Multiple authorized signers must approve each batch of certificates. This prevents fraud and ensures accountability.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="text-center">
                    <div class="relative mb-8">
                        <div class="w-20 h-20 bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-qrcode text-white text-2xl"></i>
                        </div>
                        <div class="absolute -top-2 -left-2 w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center">
                            <span class="text-pink-600 font-bold">3</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Verify Anywhere</h3>
                    <p class="text-gray-600">
                        Graduates receive certificates with QR codes. Employers verify authenticity instantly by scanning or entering the hash online.
                    </p>
                </div>
            </div>

            <!-- Visual Timeline -->
            <div class="mt-16 bg-gradient-to-r from-blue-50 via-purple-50 to-pink-50 rounded-2xl p-8">
                <div class="flex flex-wrap items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-database text-blue-600"></i>
                        <span class="text-sm font-medium text-gray-700">Data Upload</span>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-lock text-purple-600"></i>
                        <span class="text-sm font-medium text-gray-700">Hash Generation</span>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-users text-pink-600"></i>
                        <span class="text-sm font-medium text-gray-700">Multi-Sig Approval</span>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-qrcode text-green-600"></i>
                        <span class="text-sm font-medium text-gray-700">QR Generation</span>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-600"></i>
                        <span class="text-sm font-medium text-gray-700">Verification</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partner Institutions Section -->
    <section id="institutions" class="py-20 px-4 sm:px-6 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                    Trusted by Leading <span class="gradient-text">Institutions</span>
                </h2>
                <p class="text-xl text-gray-600">
                    Join the growing network of African universities securing their credentials
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">
                @php
                    $institutions = [
                        ['name' => 'St. Lawrence University', 'logo' => '🏛️'],
                        ['name' => 'Makerere University', 'logo' => '🎓'],
                        ['name' => 'University of Lagos', 'logo' => '📚'],
                        ['name' => 'University of Nairobi', 'logo' => '🔬'],
                        ['name' => 'University of Ghana', 'logo' => '🌍'],
                    ];
                @endphp

                @foreach($institutions as $institution)
                    <div class="bg-white rounded-xl p-6 text-center shadow-sm hover:shadow-md transition-all">
                        <div class="text-4xl mb-3">{{ $institution['logo'] }}</div>
                        <p class="text-sm font-medium text-gray-900">{{ $institution['name'] }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Stats -->
            <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-3xl font-bold gradient-text mb-2">50+</div>
                    <p class="text-gray-600">Partner Universities</p>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold gradient-text mb-2">12K+</div>
                    <p class="text-gray-600">Certificates Issued</p>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold gradient-text mb-2">45K+</div>
                    <p class="text-gray-600">Verifications</p>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold gradient-text mb-2">8</div>
                    <p class="text-gray-600">Countries</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-blue-600 to-purple-600">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-6">
                Ready to Verify a Certificate?
            </h2>
            <p class="text-xl text-blue-100 mb-8">
                Enter the certificate hash or scan the QR code to verify authenticity instantly
            </p>

            <div class="max-w-md mx-auto">
                <form action="" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <input
                        type="text"
                        name="hash"
                        placeholder="Paste certificate hash here"
                        class="flex-1 px-4 py-3 rounded-lg border-2 border-white/20 bg-white/10 backdrop-blur text-white placeholder-white/70 focus:ring-2 focus:ring-white focus:border-transparent outline-none transition"
                        required
                    >
                    <button type="submit" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                        <i class="fas fa-search mr-2"></i>Verify Now
                    </button>
                </form>
            </div>

            <div class="mt-8 flex justify-center space-x-4">
                <a href="#" class="text-white/80 hover:text-white transition">
                    <i class="fab fa-twitter text-xl"></i>
                </a>
                <a href="#" class="text-white/80 hover:text-white transition">
                    <i class="fab fa-linkedin text-xl"></i>
                </a>
                <a href="#" class="text-white/80 hover:text-white transition">
                    <i class="fab fa-facebook text-xl"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                    Frequently Asked <span class="gradient-text">Questions</span>
                </h2>
            </div>

            <div class="space-y-4">
                @php
                    $faqs = [
                        ['q' => 'How does blockchain prevent fake certificates?', 'a' => 'Each certificate is assigned a unique cryptographic hash (SHA-256) based on its content. Any alteration to the certificate changes the hash, making it immediately detectable as invalid.'],
                        ['q' => 'What is multi-signature approval?', 'a' => 'Multi-signature requires multiple authorized signers (e.g., Registrar, Dean, VC) to approve certificate batches before issuance. This prevents any single person from issuing fraudulent certificates.'],
                        ['q' => 'Do I need an account to verify certificates?', 'a' => 'No! Anyone can verify certificates instantly without creating an account. Just scan the QR code or enter the certificate hash on our public verifier.'],
                        ['q' => 'How do universities get started?', 'a' => 'Universities can register on our platform, get verified, and start issuing blockchain-secured certificates within 24 hours. Contact our team for onboarding.'],
                        ['q' => 'Is my data secure?', 'a' => 'Yes. We use military-grade encryption and follow strict data protection standards. Certificate data is hashed and cannot be tampered with.'],
                    ];
                @endphp

                @foreach($faqs as $index => $faq)
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button onclick="toggleFAQ({{ $index }})" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                            <span class="font-medium text-gray-900">{{ $faq['q'] }}</span>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" id="faq-icon-{{ $index }}"></i>
                        </button>
                        <div id="faq-answer-{{ $index }}" class="hidden px-6 pb-4 text-gray-600">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-link text-white text-sm"></i>
                        </div>
                        <span class="text-xl font-bold text-white">AcadChain</span>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Blockchain-powered certificate verification for African universities.
                    </p>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Platform</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#features" class="hover:text-white transition">Features</a></li>
                        <li><a href="#how-it-works" class="hover:text-white transition">How It Works</a></li>
                        <li><a href="#verify" class="hover:text-white transition">Verify Certificate</a></li>
                        <li><a href="#" class="hover:text-white transition">For Institutions</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Help Center</a></li>
                        <li><a href="#" class="hover:text-white transition">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white transition">API Documentation</a></li>
                        <li><a href="#" class="hover:text-white transition">Status</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Legal</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-white transition">Data Protection</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} AcadChain. All rights reserved. Made with ❤️ for African education.</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleFAQ(index) {
            const answer = document.getElementById(`faq-answer-${index}`);
            const icon = document.getElementById(`faq-icon-${index}`);

            answer.classList.toggle('hidden');
            icon.style.transform = answer.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Intersection Observer for animations
        const observerOptions = { threshold: 0.1 };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-slide-up, .animate-fade-in').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.8s ease-out';
            observer.observe(el);
        });
    </script>
</body>
</html>
