<div class="p-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('admin.institutions.details', ['hash' => $institution->details_hash]) }}"
               class="text-blue-600 hover:text-blue-800 dark:text-blue-400 text-sm">
                &larr; Back to Institution
            </a>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-2">Certificate Batches</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $institution->name }}</p>
        </div>
    </div>

    @if(session('status'))
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4 mb-6">
            <p class="text-sm text-green-600 dark:text-green-400">{{ session('status') }}</p>
        </div>
    @endif

    @if($batches->isEmpty())
        <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-8 text-center">
            <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-gray-500 dark:text-gray-400">No batches yet</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($batches as $batch)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ $batch->label }}</h3>
                            @if($batch->status === 'pending')
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                                    Pending
                                </span>
                            @elseif($batch->status === 'pending_review')
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                                    Under Review
                                </span>
                            @elseif($batch->status === 'approved')
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                    Approved
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                    Rejected
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $batch->batch_number }}</p>
                    </div>

                    <div class="p-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Total Students</p>
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $batch->total_count }}</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Created</p>
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $batch->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <div class="p-4 bg-gray-50 dark:bg-gray-700/50">
                        <a href="{{ route('admin.institution.batch-details', ['hash' => $institution->details_hash, 'id' => $batch->id]) }}"
                           class="block w-full text-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>