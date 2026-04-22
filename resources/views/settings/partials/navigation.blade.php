<div class="w-full md:w-56 shrink-0">
    <nav class="space-y-1">

        <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-widest text-gray-400 dark:text-gray-500">
            Account
        </p>

        <a href="{{ route('settings.profile') }}"
           @class([
               'group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150',
               'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400' => request()->routeIs('settings.profile*'),
               'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-900 dark:hover:text-gray-200' => !request()->routeIs('settings.profile*'),
           ])>
            <span @class([
                'flex items-center justify-center w-8 h-8 rounded-md transition-colors duration-150',
                'bg-blue-100 dark:bg-blue-800/50 text-blue-600 dark:text-blue-400' => request()->routeIs('settings.profile*'),
                'bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 group-hover:bg-gray-200 dark:group-hover:bg-gray-700' => !request()->routeIs('settings.profile*'),
            ])>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </span>
            <span>Profile</span>
            @if(request()->routeIs('settings.profile*'))
                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-blue-500"></span>
            @endif
        </a>

        <a href="{{ route('settings.password') }}"
           @class([
               'group flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-150',
               'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400' => request()->routeIs('settings.password*'),
               'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-gray-900 dark:hover:text-gray-200' => !request()->routeIs('settings.password*'),
           ])>
            <span @class([
                'flex items-center justify-center w-8 h-8 rounded-md transition-colors duration-150',
                'bg-blue-100 dark:bg-blue-800/50 text-blue-600 dark:text-blue-400' => request()->routeIs('settings.password*'),
                'bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 group-hover:bg-gray-200 dark:group-hover:bg-gray-700' => !request()->routeIs('settings.password*'),
            ])>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </span>
            <span>Password</span>
            @if(request()->routeIs('settings.password*'))
                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-blue-500"></span>
            @endif
        </a>

    </nav>
</div>
