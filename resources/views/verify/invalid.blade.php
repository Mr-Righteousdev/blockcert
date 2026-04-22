@extends('verify.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-red-500 dark:border-red-500 overflow-hidden">
    <div class="bg-red-500 p-4">
        <div class="flex items-center justify-center gap-2">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h1 class="text-xl font-bold text-white">INVALID</h1>
        </div>
    </div>

    <div class="p-6">
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-4">
            <p class="text-sm text-red-600 dark:text-red-400">{{ $message ?? 'Certificate not found in the system.' }}</p>
        </div>

        <div class="text-center">
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                This certificate is not in our records or has been revoked.
            </p>

            @if(isset($certificate) && $certificate)
            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 mb-4 text-left">
                <p class="text-xs text-gray-500 dark:text-gray-400">Student</p>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ $certificate->student_name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Institution</p>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ $certificate->institution->name ?? 'Unknown' }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Status</p>
                <p class="text-sm font-medium text-red-600 dark:text-red-400">{{ $certificate->status }}</p>
            </div>
            @endif

            <a href="{{ route('verify') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 text-sm">
                Try Another Certificate
            </a>
        </div>
    </div>
</div>
@endsection