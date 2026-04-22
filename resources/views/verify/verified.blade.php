@extends('verify.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-green-500 dark:border-green-500 overflow-hidden">
    <div class="bg-green-500 p-4">
        <div class="flex items-center justify-center gap-2">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h1 class="text-xl font-bold text-white">VERIFIED</h1>
        </div>
    </div>

    <div class="p-6">
        <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 mb-4">
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Student Name</p>
            <p class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ $certificate->student_name }}</p>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-3">
                <p class="text-xs text-gray-500 dark:text-gray-400">Programme</p>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ $certificate->programme }}</p>
            </div>
            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-3">
                <p class="text-xs text-gray-500 dark:text-gray-400">Award</p>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ $certificate->award }}</p>
            </div>
            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-3">
                <p class="text-xs text-gray-500 dark:text-gray-400">Grade</p>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ $certificate->grade }}</p>
            </div>
            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-3">
                <p class="text-xs text-gray-500 dark:text-gray-400">Graduation Year</p>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ $certificate->graduation_year }}</p>
            </div>
        </div>

        <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 mb-4">
            <p class="text-xs text-gray-500 dark:text-gray-400">Issuing Institution</p>
            <p class="text-lg font-medium text-gray-800 dark:text-gray-100">{{ $institution->name }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $institution->country }}</p>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Certificate Hash</p>
                <p class="text-xs font-mono text-gray-600 dark:text-gray-300 break-all">{{ $certificate->certificate_hash }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-500 dark:text-gray-400">Issued On</p>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ $certificate->issued_at?->format('F d, Y') ?? $certificate->created_at->format('F d, Y') }}</p>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('verify') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 text-sm">
                Verify Another Certificate
            </a>
        </div>
    </div>
</div>
@endsection