<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">The Ledger</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Blockchain-style view of all issued certificates</p>
    </div>

    @if($certificates->isEmpty())
        <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-8 text-center">
            <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-gray-500 dark:text-gray-400">No certificates in the ledger yet</p>
        </div>
    @else
        <div class="overflow-x-auto pb-4">
            <div class="flex gap-0" style="min-width: max-content;">
                @foreach($certificates as $index => $certificate)
                    <div class="flex items-center">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-4 min-w-64 w-64 relative">
                            <div class="absolute -left-3 top-1/2 transform -translate-y-1/2 w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-xs font-bold">{{ $index + 1 }}</span>
                            </div>

                            <div class="mb-3">
                                <p class="text-xs text-gray-500 dark:text-gray-400">Block #{{ $certificate->id }}</p>
                                <p class="text-xs font-mono text-gray-600 dark:text-gray-300 break-all">{{ substr($certificate->certificate_hash, 0, 16) }}...</p>
                            </div>

                            <div class="space-y-2 text-xs">
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">Student</p>
                                    <p class="font-medium text-gray-800 dark:text-gray-200">{{ $certificate->student_name }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">Institution</p>
                                    <p class="font-medium text-gray-800 dark:text-gray-200">{{ $certificate->institution->name }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">Timestamp</p>
                                    <p class="font-medium text-gray-800 dark:text-gray-200">{{ $certificate->issued_at?->format('M d, Y H:i') ?? $certificate->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>

                            <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                                <p class="text-xs text-gray-500 dark:text-gray-400">Previous Hash</p>
                                <p class="text-xs font-mono text-gray-600 dark:text-gray-300 break-all">{{ substr($certificate->previous_hash, 0, 12) }}...</p>
                            </div>
                        </div>

                        @if(!$loop->last)
                            <div class="flex items-center px-2">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
            <p class="text-sm text-blue-600 dark:text-blue-400">
                <strong>Blockchain Concept:</strong> Each block contains the hash of all previous blocks, creating an immutable chain.
                If any data is tampered with, the hash would change and break the chain.
            </p>
        </div>
    @endif
</div>