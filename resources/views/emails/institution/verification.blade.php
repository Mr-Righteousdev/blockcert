<x-layouts.auth>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Verify Your Institution Email</h1>

        <p class="text-gray-600 dark:text-gray-400 mb-6">
            Thank you for registering <strong>{{ $institution->name }}</strong>. Please verify your email address by clicking the button below.
        </p>

        <div class="text-center">
            <a href="{{ $verificationUrl }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-lg">
                Verify Email Address
            </a>
        </div>

        <p class="text-sm text-gray-500 dark:text-gray-400 mt-6">
            If you did not register an institution on {{ config('app.name') }}, you can ignore this email.
        </p>
    </div>
</x-layouts.auth>