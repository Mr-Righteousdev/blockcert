<x-layouts.auth>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6 text-center">
            <div class="mb-4">
                <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center mx-auto">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-2">Registration Submitted!</h1>

            <p class="text-gray-600 dark:text-gray-400 mb-6">
                We've sent a verification email to your registered email address.
            </p>

            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 mb-6">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Please check your inbox (and spam folder) for an email from us. Click the verification link in the email to confirm your email address.
                </p>
            </div>

            <div class="space-y-3">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    <strong>What's next?</strong>
                </p>
                <ol class="text-sm text-gray-600 dark:text-gray-400 text-left space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-blue-600 font-bold">1.</span>
                        Verify your email address by clicking the link in the email
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-blue-600 font-bold">2.</span>
                        Our team will review your institution's application
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-blue-600 font-bold">3.</span>
                        You'll receive an email once your institution is approved
                    </li>
                </ol>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('home') }}"
                   class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                    Return to Homepage
                </a>
            </div>
        </div>
    </div>
</x-layouts.auth>