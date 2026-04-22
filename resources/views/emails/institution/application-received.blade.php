<x-layouts.auth>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">New Institution Registration</h1>

        <p class="text-gray-600 dark:text-gray-400 mb-6">
            An institution has submitted a registration application and requires your review.
        </p>

        <div class="space-y-4">
            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Institution Name</h3>
                <p class="text-gray-900 dark:text-gray-100">{{ $institution->name }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Institution Email</h3>
                <p class="text-gray-900 dark:text-gray-100">{{ $institution->email }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Country</h3>
                <p class="text-gray-900 dark:text-gray-100">{{ $institution->country }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Contact Person</h3>
                <p class="text-gray-900 dark:text-gray-100">{{ $institution->contact_name }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Contact Email</h3>
                <p class="text-gray-900 dark:text-gray-100">{{ $institution->contact_email }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Contact Phone</h3>
                <p class="text-gray-900 dark:text-gray-100">{{ $institution->contact_phone }}</p>
            </div>
        </div>
    </div>
</x-layouts.auth>