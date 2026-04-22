<div class="p-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('admin.institution.batches', ['hash' => $institution->details_hash]) }}"
               class="text-blue-600 hover:text-blue-800 dark:text-blue-400 text-sm">
                &larr; Back to Batches
            </a>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-2">Batch Details</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $batch->label }} - {{ $batch->batch_number }}</p>
        </div>
        <div>
            @if($batch->status === 'pending')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                    Pending Review
                </span>
            @elseif($batch->status === 'approved')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                    Approved
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                    Rejected
                </span>
            @endif
        </div>
    </div>

    @if(session('status'))
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4 mb-6">
            <p class="text-sm text-green-600 dark:text-green-400">{{ session('status') }}</p>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden mb-6">
        <div class="p-4 bg-gray-50 dark:bg-gray-700 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Students</p>
                <p class="text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $batch->certificates->count() }}</p>
            </div>
            <div class="flex gap-2">
                @if($batch->status === 'pending')
                    <button wire:click="approveBatch"
                            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
                        Approve Batch
                    </button>
                    <button wire:click="rejectBatch"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition">
                        Reject Batch
                    </button>
                @endif
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Student Name</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Student ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Programme</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Award</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Grade</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Year</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($batch->certificates as $certificate)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $certificate->student_name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $certificate->student_id_number }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $certificate->programme }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $certificate->award }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $certificate->grade }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-200">{{ $certificate->graduation_year }}</td>
                            <td class="px-4 py-3">
                                @if($certificate->status === 'pending')
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                                        Pending
                                    </span>
                                @elseif($certificate->status === 'flagged')
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                        Flagged
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                        Active
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if($certificate->status === 'pending')
                                    <button wire:click="flagStudent({{ $certificate->id }})"
                                            class="text-amber-600 hover:text-amber-800 dark:text-amber-400 text-sm mr-2">
                                        Flag
                                    </button>
                                    <button wire:click="removeStudent({{ $certificate->id }})"
                                            class="text-red-600 hover:text-red-800 dark:text-red-400 text-sm">
                                        Remove
                                    </button>
                                @elseif($certificate->status === 'flagged')
                                    <button wire:click="unflagStudent({{ $certificate->id }})"
                                            class="text-green-600 hover:text-green-800 dark:text-green-400 text-sm">
                                        Unflag
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>