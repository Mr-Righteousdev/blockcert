<x-layouts.auth>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Congratulations!</h1>

        <p class="text-gray-600 dark:text-gray-400 mb-6">
            Your institution <strong>{{ $institution->name }}</strong> has been approved. You can now set up your account and start issuing certificates.
        </p>

        <div class="text-center">
            <a href="{{ $passwordResetUrl }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-lg">
                Set Up Your Account
            </a>
        </div>

        <p class="text-sm text-gray-500 dark:text-gray-400 mt-6">
            This link will expire in {{ config('auth.password_timeout', 60) }} minutes.
        </p>
    </div>
</x-layouts.auth>