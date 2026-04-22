<section class="w-full">
    <x-slot:pageName>Edit role</x-slot:pageName>

    <!-- Page Heading -->
    <div class="border-b border-gray-200 dark:border-gray-700 pb-5 mb-5">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
            Edit Role
        </h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Update role details and manage associated permissions
        </p>
    </div>

    <!-- Success Message -->
    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg flex items-center gap-3">
            <svg class="w-5 h-5 text-green-600 dark:text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm text-green-600 dark:text-green-400">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Error Summary -->
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
            <div class="flex items-center gap-2 mb-2">
                <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="text-sm font-medium text-red-800 dark:text-red-300">
                    There were {{ $errors->count() }} errors with your submission
                </h3>
            </div>
            <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-400 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <form wire:submit="editRole" class="space-y-6">
        <!-- Role Name Field -->
        <div class="max-w-md">
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Role Name <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   wire:model.live="name"
                   id="name"
                   class="w-full px-4 py-2 border rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition duration-150
                          @error('name') border-red-500 dark:border-red-500 @else border-gray-300 dark:border-gray-600 @enderror"
                   placeholder="e.g., Editor, Moderator, Manager">
            @error('name')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror

            <!-- Role slug preview -->
            @if($name)
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Slug: <span class="font-mono">{{ Str::slug($name) }}</span>
                </p>
            @endif
        </div>

        <!-- Permissions Checkbox Group -->
        <div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Permissions
                </label>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                    Select the permissions you want to assign to this role
                </p>
            </div>

            <!-- Permission Stats -->
            <div class="mb-3 flex items-center gap-3 text-xs">
                <span class="text-gray-600 dark:text-gray-400">
                    Total: <span class="font-medium text-gray-900 dark:text-white">{{ $permissions->count() }}</span>
                </span>
                <span class="text-gray-400 dark:text-gray-600">|</span>
                <span class="text-gray-600 dark:text-gray-400">
                    Selected: <span class="font-medium text-blue-600 dark:text-blue-400">{{ count($selectedPermissions ?? []) }}</span>
                </span>
                @if(count($selectedPermissions ?? []) > 0)
                    <button type="button"
                            wire:click="$set('selectedPermissions', [])"
                            class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 hover:underline">
                        Clear all
                    </button>
                @endif
            </div>

            <!-- Permissions Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4 bg-gray-50 dark:bg-gray-800/50 rounded-lg border border-gray-200 dark:border-gray-700">
                @forelse($permissions as $permission)
                    <label class="flex items-center space-x-3 cursor-pointer group p-2 rounded-lg hover:bg-white dark:hover:bg-gray-700 transition-colors duration-150">
                        <input type="checkbox"
                               wire:model.live="selectedPermissions"
                               value="{{ $permission->id }}"
                               class="w-4 h-4 text-blue-600 bg-white border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:checked:bg-blue-500 dark:focus:ring-blue-400">
                        <div class="flex-1">
                            <span class="text-sm text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white">
                                {{ $permission->name }}
                            </span>
                            @if(Str::contains($permission->name, 'admin') || Str::contains($permission->name, 'super'))
                                <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200">
                                    Admin
                                </span>
                            @endif
                        </div>
                    </label>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 col-span-3 text-center py-8">
                        No permissions available to assign
                    </p>
                @endforelse
            </div>
            @error('selectedPermissions')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Permission Summary (shown when permissions are selected) -->
        @if(count($selectedPermissions ?? []) > 0)
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <h4 class="text-sm font-medium text-blue-800 dark:text-blue-300">Selected Permissions Summary</h4>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @php
                                $selectedPermissionNames = $permissions->whereIn('id', $selectedPermissions)->pluck('name');
                            @endphp
                            @foreach($selectedPermissionNames as $permissionName)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                                    {{ $permissionName }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Role Info Card (for existing role) -->
        <div class="bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300">Role Information</h4>
                    <ul class="mt-1 text-xs text-gray-600 dark:text-gray-400 space-y-1">
                        <li>• Created: {{ optional($role->created_at)->format('F j, Y') ?? 'N/A' }}</li>
                        <li>• Last updated: {{ optional($role->updated_at)->format('F j, Y') ?? 'N/A' }}</li>
                        <li>• Users with this role: <span class="font-medium">{{ $role->users_count ?? 0 }}</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('admin.roles.index') }}"
               class="inline-flex items-center px-5 py-2.5 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 dark:focus:ring-offset-gray-800">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Cancel
            </a>

            <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-50 disabled:cursor-not-allowed"
                    wire:loading.attr="disabled"
                    wire:target="editRole">
                <!-- Normal State -->
                <span wire:loading.remove wire:target="editRole" class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Update Role
                </span>

                <!-- Loading State -->
                <span wire:loading wire:target="editRole" class="flex items-center">
                    <svg class="w-4 h-4 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Updating...
                </span>
            </button>
        </div>
    </form>

    <!-- Delete Role Section (for non-protected roles) -->
    @can('delete roles')
        @if(!in_array($role->name, ['super-admin', 'admin']))
            <div class="mt-8 pt-6 border-t border-red-200 dark:border-red-800">
                <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-6">
                    <h3 class="text-lg font-medium text-red-800 dark:text-red-300 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Danger Zone
                    </h3>
                    <p class="text-sm text-red-600 dark:text-red-400 mb-4">
                        Once you delete this role, users with this role will lose all associated permissions. This action cannot be undone.
                    </p>

                    <button type="button"
                            onclick="openDeleteModal()"
                            class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete Role
                    </button>
                </div>
            </div>
        @endif
    @endcan

    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75 transition-opacity" onclick="closeDeleteModal()"></div>

            <!-- Modal panel -->
            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600 dark:text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white" id="modal-title">
                                Delete Role
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Are you sure you want to delete the role <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $role->name }}</span>?
                                </p>
                                <p class="text-sm font-medium text-red-600 dark:text-red-400 mt-2">
                                    @if($role->users_count > 0)
                                        <span class="block mb-1">⚠️ This role is assigned to {{ $role->users_count }} user(s).</span>
                                    @endif
                                    This action cannot be undone. All permissions associated with this role will be removed.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button"
                            wire:click="deleteRole({{ $role->id }})"
                            onclick="closeDeleteModal()"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Delete Role
                    </button>
                    <button type="button"
                            onclick="closeDeleteModal()"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Modal -->
    <script>
        function openDeleteModal() {
            document.getElementById('delete-modal').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</section>
