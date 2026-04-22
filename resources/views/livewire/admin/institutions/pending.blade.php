<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Institution Applications</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Review pending institution registration applications</p>
    </div>

    <!-- Status Tabs -->
    <div class="flex gap-4 mb-6">
        <div class="bg-amber-100 dark:bg-amber-900/20 rounded-lg px-4 py-2">
            <p class="text-xs font-medium text-amber-600 dark:text-amber-400 uppercase">Awaiting Email Verification</p>
            <p class="text-2xl font-bold text-amber-700 dark:text-amber-300">{{ $counts['pending_verification'] }}</p>
        </div>
        <div class="bg-blue-100 dark:bg-blue-900/20 rounded-lg px-4 py-2">
            <p class="text-xs font-medium text-blue-600 dark:text-blue-400 uppercase">Pending Review</p>
            <p class="text-2xl font-bold text-blue-700 dark:text-blue-300">{{ $counts['pending'] }}</p>
        </div>
    </div>

    @if($pendingInstitutions->isEmpty())
        <div class="bg-gray-100 dark:bg-gray-800 rounded-lg p-8 text-center">
            <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-gray-500 dark:text-gray-400">No pending applications</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($pendingInstitutions as $institution)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <!-- Header -->
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $institution->name }}</h3>
                            @if($institution->isPendingVerification())
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                                    Awaiting Verification
                                </span>
                            @elseif($institution->isPending())
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                                    Pending Review
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $institution->country }}</p>
                    </div>

                    <!-- Details -->
                    <div class="p-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Contact Person</p>
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $institution->contact_name }}</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Email</p>
                            <p class="text-sm text-gray-700 dark:text-gray-300 truncate">{{ $institution->contact_email }}</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Applied</p>
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $institution->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 flex gap-2">
                        <a href="{{ route('admin.institutions.details', ['hash' => $institution->details_hash]) }}"
                           class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                            View Details
                        </a>
                        @if(!$institution->isPendingVerification())
                            <div class="flex-1">
                                
                                <form action="{{ route('admin.institutions.approve', ['hash' => $institution->details_hash]) }}"
                                      method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition">
                                        Approve
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
