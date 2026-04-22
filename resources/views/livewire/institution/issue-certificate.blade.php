<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Issue Certificate</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Issue a single certificate for a student</p>
    </div>

    @if($certificate)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Certificate Issued Successfully</h2>
                <button wire:click="resetForm"
                        class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400">
                    Issue Another
                </button>
            </div>

            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4 mb-4">
                <p class="text-sm text-green-600 dark:text-green-400">
                    Certificate hash: {{ $certificate->certificate_hash }}
                </p>
            </div>

            <div class="text-center mb-4">
                <img src="{{ $qrCode }}" alt="QR Code" class="mx-auto border-4 border-white dark:border-gray-700 rounded-lg" />
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Scan to verify</p>
            </div>

            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Student Name</p>
                        <p class="font-medium text-gray-800 dark:text-gray-200">{{ $certificate->student_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Student ID</p>
                        <p class="font-medium text-gray-800 dark:text-gray-200">{{ $certificate->student_id_number }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Programme</p>
                        <p class="font-medium text-gray-800 dark:text-gray-200">{{ $certificate->programme }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Award</p>
                        <p class="font-medium text-gray-800 dark:text-gray-200">{{ $certificate->award }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Grade</p>
                        <p class="font-medium text-gray-800 dark:text-gray-200">{{ $certificate->grade }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Graduation Year</p>
                        <p class="font-medium text-gray-800 dark:text-gray-200">{{ $certificate->graduation_year }}</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <form wire:submit="submit" class="space-y-4">
            @csrf

            @if($errors->any())
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                    <ul class="list-disc list-inside text-sm text-red-600 dark:text-red-400">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <x-forms.input label="Student Name" name="student_name" type="text"
                               placeholder="John Doe" wire:model="student_name" autofocus />
            </div>

            <div>
                <x-forms.input label="Student ID Number" name="student_id_number" type="text"
                               placeholder="STU/2024/001" wire:model="student_id_number" />
            </div>

            <div>
                <x-forms.input label="Programme" name="programme" type="text"
                               placeholder="Bachelor of Science in Computer Science" wire:model="programme" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-forms.input label="Award" name="award" type="text"
                                   placeholder="BSc" wire:model="award" />
                </div>
                <div>
                    <x-forms.input label="Grade" name="grade" type="text"
                                   placeholder="First Class" wire:model="grade" />
                </div>
            </div>

            <div>
                <x-forms.input label="Graduation Year" name="graduation_year" type="number"
                               placeholder="2024" wire:model="graduation_year" />
            </div>

            <x-button type="primary" class="w-full" :disabled="$isSubmitting">
                @if($isSubmitting)
                    Issuing...
                @else
                    Issue Certificate
                @endif
            </x-button>
        </form>
    @endif
</div>