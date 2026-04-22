<x-layouts.auth>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-4">Pending Batch Approval</h1>

        <p class="text-gray-600 dark:text-gray-400 mb-6">
            A new batch requires your approval before certificates can be issued.
        </p>

        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Batch #{{ $batch->batch_number }}</h2>
            <div class="grid grid-cols-2 gap-4 mt-4">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
                    <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ $batch->total_count }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Required Signatures</p>
                    <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ $batch->required_signatures }}</p>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-sm text-gray-500 dark:text-gray-400">Progress</p>
                <p class="text-lg font-medium text-gray-800 dark:text-gray-100">{{ $batch->current_signatures }} of {{ $batch->required_signatures }} approved</p>
            </div>
        </div>

        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
            Please log in to approve this batch.
        </p>

        <div class="text-center">
            <a href="{{ route('institution.pending-approvals') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-lg">
                View Pending Batches
            </a>
        </div>
    </div>
</x-layouts.auth>