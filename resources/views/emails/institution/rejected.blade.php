<x-layouts.auth>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Registration Declined</h1>

        <p class="text-gray-600 dark:text-gray-400 mb-6">
            We regret to inform you that your institution's registration application for <strong>{{ $institution->name }}</strong> has been declined.
        </p>

        @if($reason)
        <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 mb-6">
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Reason:</h3>
            <p class="text-gray-900 dark:text-gray-100">{{ $reason }}</p>
        </div>
        @endif

        <p class="text-sm text-gray-500 dark:text-gray-400">
            If you believe this was a mistake or have any questions, please contact our support team.
        </p>
    </div>
</x-layouts.auth>