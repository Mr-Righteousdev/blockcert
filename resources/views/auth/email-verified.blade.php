<x-layouts.auth>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6 text-center">
            <div class="mb-4">
                <div class="w-16 h-16 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-2">Email Verified!</h1>

            <p class="text-gray-600 dark:text-gray-400 mb-6">
                Your email address has been successfully verified.
            </p>

            <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4 mb-6">
                <p class="text-sm text-amber-700 dark:text-amber-400">
                    <strong>Your application is now pending review.</strong>
                </p>
                <p class="text-sm text-amber-600 dark:text-amber-500 mt-2">
                    Our team will review your institution's application. You'll receive an email once your institution is approved.
                </p>
            </div>

            <div class="space-y-3">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    <strong>What happens next?</strong>
                </p>
                <ol class="text-sm text-gray-600 dark:text-gray-400 text-left space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-blue-600 font-bold">1.</span>
                        Your application is being reviewed by our team
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-blue-600 font-bold">2.</span>
                        Once approved, you'll receive an email with login instructions
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-blue-600 font-bold">3.</span>
                        You can then log in and start issuing certificates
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