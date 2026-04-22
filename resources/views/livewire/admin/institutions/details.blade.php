<div class="p-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('admin.institutions.pending') }}"
               class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">
                &larr; Back to Pending Applications
            </a>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-2">{{ $institution->name }}</h1>
        </div>
        <div>
            @if($institution->isPendingVerification())
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                    Awaiting Email Verification
                </span>
            @elseif($institution->isPending())
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                    Pending Review
                </span>
            @elseif($institution->isApproved())
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                    Approved
                </span>
            @elseif($institution->isRejected())
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                    Rejected
                </span>
            @elseif($institution->isSuspended())
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300">
                    Suspended
                </span>
            @endif
        </div>
    </div>

    @if(session('status'))
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4 mb-6">
            <p class="text-sm text-green-600 dark:text-green-400">{{ session('status') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-6">
            <p class="text-sm text-red-600 dark:text-red-400">{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Institution Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Institution Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Institution Name</p>
                        <p class="text-gray-900 dark:text-gray-100 font-medium">{{ $institution->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Institution Email</p>
                        <p class="text-gray-900 dark:text-gray-100">{{ $institution->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Country</p>
                        <p class="text-gray-900 dark:text-gray-100">{{ $institution->country }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Website</p>
                        <p class="text-gray-900 dark:text-gray-100">
                            @if($institution->website)
                                <a href="{{ $institution->website }}" target="_blank" class="text-blue-600 hover:underline">{{ $institution->website }}</a>
                            @else
                                <span class="text-gray-400">Not provided</span>
                            @endif
                        </p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Address</p>
                        <p class="text-gray-900 dark:text-gray-100">{{ $institution->address ?? 'Not provided' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Registration Number</p>
                        <p class="text-gray-900 dark:text-gray-100">{{ $institution->registration_number ?? 'Not provided' }}</p>
                    </div>
                </div>
            </div>

            <!-- Contact Person Details -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Contact Person Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Name</p>
                        <p class="text-gray-900 dark:text-gray-100 font-medium">{{ $institution->contact_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
                        <p class="text-gray-900 dark:text-gray-100">{{ $institution->contact_email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Phone</p>
                        <p class="text-gray-900 dark:text-gray-100">{{ $institution->contact_phone }}</p>
                    </div>
                </div>
            </div>

            <!-- Application Timeline -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Application Timeline</h2>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Applied</p>
                        <p class="text-gray-900 dark:text-gray-100">{{ $institution->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                    @if($institution->email_verified_at)
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Email Verified</p>
                            <p class="text-gray-900 dark:text-gray-100">{{ $institution->email_verified_at->format('M d, Y h:i A') }}</p>
                        </div>
                    @endif
                    @if($institution->approved_at)
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Approved</p>
                            <p class="text-gray-900 dark:text-gray-100">{{ $institution->approved_at->format('M d, Y h:i A') }}</p>
                        </div>
                    @endif
                    @if($institution->rejected_at)
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Rejected</p>
                            <p class="text-gray-900 dark:text-gray-100">{{ $institution->rejected_at->format('M d, Y h:i A') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions Panel -->
        <div class="space-y-6">
            @if($institution->isPending())
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Actions</h2>
                    <div class="space-y-3">
                        <form action="{{ route('admin.institutions.approve', ['hash' => $institution->details_hash]) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
                                Approve Institution
                            </button>
                        </form>
                        <button wire:click="openRejectModal"
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition">
                            Reject with Email
                        </button>
                        <button wire:click="openDeleteModal"
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition">
                            Reject & Delete (Fraud)
                        </button>
                    </div>
                </div>
            @elseif($institution->isApproved())
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Actions</h2>
                    <form action="{{ route('admin.institutions.suspend', ['hash' => $institution->details_hash]) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white font-medium rounded-lg transition">
                            Suspend Institution
                        </button>
                    </form>
                </div>
            @elseif($institution->isSuspended())
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Actions</h2>
                    <form action="{{ route('admin.institutions.reactivate', ['hash' => $institution->details_hash]) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
                            Reactivate Institution
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- Reject Modal -->
    @if($showRejectModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Reject Institution</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4">Please provide a reason for rejecting this institution application.</p>
                <form wire:submit="reject">
                    <div class="mb-4">
                        <label for="rejectReason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reason</label>
                        <textarea id="rejectReason" wire:model="rejectReason" rows="4"
                                  class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Enter reason for rejection..."></textarea>
                        @error('rejectReason')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex gap-3">
                        <button type="button" wire:click="closeRejectModal"
                                class="flex-1 px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-medium rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                            Cancel
                        </button>
                        <button type="submit"
                                class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition">
                            Reject & Email
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Delete Modal (Fraud) -->
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full p-6">
                <h3 class="text-lg font-semibold text-red-600 dark:text-red-400 mb-4">Delete Institution (Fraud Case)</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    This will permanently delete the institution and its associated user account.
                    Type <strong>{{ $institution->name }}</strong> to confirm.
                </p>
                <form wire:submit="delete">
                    <div class="mb-4">
                        <label for="deleteConfirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Institution Name</label>
                        <input type="text" id="deleteConfirmation" wire:model="deleteConfirmation"
                               class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Type institution name">
                        @error('deleteConfirmation')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex gap-3">
                        <button type="button" wire:click="closeDeleteModal"
                                class="flex-1 px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-medium rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                            Cancel
                        </button>
                        <button type="submit"
                                class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition">
                            Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>