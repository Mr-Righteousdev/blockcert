<section class="w-full">
    <!-- Page Heading -->
    <div class="border-b border-gray-200 dark:border-gray-700 pb-5 mb-5">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
            Create New User
        </h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Add a new user to the system and assign their initial roles
        </p>
    </div>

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
    <form wire:submit="createUser" class="space-y-6 max-w-2xl">
        <!-- Name Field -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Full Name <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   wire:model.live="name"
                   id="name"
                   class="w-full px-4 py-2 border rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition duration-150
                          @error('name') border-red-500 dark:border-red-500 @else border-gray-300 dark:border-gray-600 @enderror"
                   placeholder="John Doe"
                   autofocus>
            @error('name')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Email Field -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Email Address <span class="text-red-500">*</span>
            </label>
            <input type="email"
                   wire:model.live="email"
                   id="email"
                   class="w-full px-4 py-2 border rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition duration-150
                          @error('email') border-red-500 dark:border-red-500 @else border-gray-300 dark:border-gray-600 @enderror"
                   placeholder="john@example.com">
            @error('email')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password Field (for new users) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Password <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password"
                           wire:model.live="password"
                           id="password"
                           class="w-full px-4 py-2 border rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition duration-150 pr-10
                                  @error('password') border-red-500 dark:border-red-500 @else border-gray-300 dark:border-gray-600 @enderror"
                           placeholder="••••••••">
                    <button type="button"
                            onclick="togglePasswordVisibility('password')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Confirm Password <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password"
                           wire:model.live="password_confirmation"
                           id="password_confirmation"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition duration-150 pr-10"
                           placeholder="••••••••">
                    <button type="button"
                            onclick="togglePasswordVisibility('password_confirmation')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Password Strength Indicator -->
        @if(strlen($password ?? '') > 0)
            <div class="mt-1">
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                        <div class="h-full transition-all duration-300 {{
                            strlen($password) < 6 ? 'w-1/4 bg-red-500' :
                            (strlen($password) < 8 ? 'w-2/4 bg-yellow-500' :
                            (preg_match('/[A-Z]/', $password) && preg_match('/[0-9]/', $password) && preg_match('/[^A-Za-z0-9]/', $password) ? 'w-full bg-green-500' :
                            (strlen($password) >= 8 ? 'w-3/4 bg-blue-500' : 'w-2/4 bg-yellow-500')))
                        }}"></div>
                    </div>
                    <span class="text-xs {{
                        strlen($password) < 6 ? 'text-red-600 dark:text-red-400' :
                        (strlen($password) < 8 ? 'text-yellow-600 dark:text-yellow-400' :
                        (preg_match('/[A-Z]/', $password) && preg_match('/[0-9]/', $password) && preg_match('/[^A-Za-z0-9]/', $password) ? 'text-green-600 dark:text-green-400' :
                        (strlen($password) >= 8 ? 'text-blue-600 dark:text-blue-400' : 'text-yellow-600 dark:text-yellow-400')))
                    }}">
                        @if(strlen($password) < 6)
                            Weak
                        @elseif(strlen($password) < 8)
                            Fair
                        @elseif(preg_match('/[A-Z]/', $password) && preg_match('/[0-9]/', $password) && preg_match('/[^A-Za-z0-9]/', $password))
                            Strong
                        @else
                            Good
                        @endif
                    </span>
                </div>

                <!-- Password match indicator -->
                @if(strlen($password_confirmation ?? '') > 0)
                    <div class="mt-1 text-xs">
                        @if($password === $password_confirmation)
                            <span class="text-green-600 dark:text-green-400 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Passwords match
                            </span>
                        @else
                            <span class="text-red-600 dark:text-red-400 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Passwords do not match
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <!-- Locale Select -->
        {{-- <div>
            <label for="locale" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Select Language
            </label>
            <select wire:model="locale"
                    id="locale"
                    name="locale"
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition duration-150">
                <option value="" disabled selected>Select a language</option>
                @foreach($locales as $key => $locale)
                    <option value="{{ $key }}">{{ $locale }}</option>
                @endforeach
            </select>
            @error('locale')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div> --}}

        <!-- Roles Checkbox Group -->
        <div>
            <div class="mb-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    User Roles
                </label>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                    Select the roles you want to assign to this user
                </p>
            </div>

            <!-- Role Stats -->
            <div class="mb-3 flex items-center gap-3 text-xs">
                <span class="text-gray-600 dark:text-gray-400">
                    Available: <span class="font-medium text-gray-900 dark:text-white">{{ $roles->count() }}</span>
                </span>
                <span class="text-gray-400 dark:text-gray-600">|</span>
                <span class="text-gray-600 dark:text-gray-400">
                    Selected: <span class="font-medium text-blue-600 dark:text-blue-400">{{ count($selectedRoles ?? []) }}</span>
                </span>
                @if(count($selectedRoles ?? []) > 0)
                    <button type="button"
                            wire:click="$set('selectedRoles', [])"
                            class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 hover:underline text-xs">
                        Clear all
                    </button>
                @endif
            </div>

            <!-- Roles Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4 bg-gray-50 dark:bg-gray-800/50 rounded-lg border border-gray-200 dark:border-gray-700">
                @forelse($roles as $role)
                    <label class="flex items-center space-x-3 cursor-pointer group p-2 rounded-lg hover:bg-white dark:hover:bg-gray-700 transition-colors duration-150">
                        <input type="checkbox"
                               wire:model.live="selectedRoles"
                               value="{{ $role->id }}"
                               class="w-4 h-4 text-blue-600 bg-white border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:checked:bg-blue-500 dark:focus:ring-blue-400">
                        <div class="flex-1">
                            <span class="text-sm text-gray-700 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white">
                                {{ $role->name }}
                            </span>
                            @if($role->name === 'admin' || $role->name === 'super-admin')
                                <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200">
                                    Admin
                                </span>
                            @endif
                        </div>
                    </label>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 col-span-3 text-center py-8">
                        No roles available to assign
                    </p>
                @endforelse
            </div>
            @error('selectedRoles')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Selected Roles Summary -->
        @if(count($selectedRoles ?? []) > 0)
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <h4 class="text-sm font-medium text-blue-800 dark:text-blue-300">Selected Roles Summary</h4>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @php
                                $selectedRoleNames = $roles->whereIn('id', $selectedRoles)->pluck('name');
                            @endphp
                            @foreach($selectedRoleNames as $roleName)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                                    {{ $roleName }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Account Settings Preview -->
        <div class="bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300">Account Information</h4>
                    <ul class="mt-2 text-xs text-gray-600 dark:text-gray-400 space-y-1">
                        <li>• A verification email will be sent to the user</li>
                        <li>• User can set their own password after first login</li>
                        <li>• Roles can be modified later in user settings</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center px-5 py-2.5 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 dark:focus:ring-offset-gray-800">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Cancel
            </a>

            <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-50 disabled:cursor-not-allowed"
                    wire:loading.attr="disabled"
                    wire:target="createUser">
                <!-- Normal State -->
                <span wire:loading.remove wire:target="createUser" class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create User
                </span>

                <!-- Loading State -->
                <span wire:loading wire:target="createUser" class="flex items-center">
                    <svg class="w-4 h-4 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Creating...
                </span>
            </button>
        </div>
    </form>

    <!-- JavaScript for Password Visibility Toggle -->
    <script>
        function togglePasswordVisibility(fieldId) {
            const field = document.getElementById(fieldId);
            const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
            field.setAttribute('type', type);
        }
    </script>
</section>
