<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Upload Batch</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Upload a CSV file with student records</p>
    </div>

    @if($batch)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Batch Created Successfully</h2>
                <a href="{{ route('institution.certificates') }}" class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400">
                    View My Certificates
                </a>
            </div>

            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                <p class="text-sm text-green-600 dark:text-green-400">
                    Batch "{{ $batch->label }}" has been created and is pending approval.
                </p>
                <p class="text-sm text-green-600 dark:text-green-400 mt-1">
                    Batch number: {{ $batch->batch_number }}
                </p>
                <p class="text-sm text-green-600 dark:text-green-400 mt-1">
                    Total students: {{ $batch->total_count }}
                </p>
            </div>
        </div>
    @endif

    @if($showPreview)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Preview - {{ count($preview) }} Students</h2>
                <button wire:click="cancel" class="text-sm text-red-600 hover:text-red-800 dark:text-red-400">
                    Cancel
                </button>
            </div>

            @if(!empty($parseErrors))
                <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4 mb-4">
                    <p class="text-sm text-amber-600 dark:text-amber-400 mb-2">Errors found:</p>
                    <ul class="list-disc list-inside text-sm text-amber-600 dark:text-amber-400">
                        @foreach($parseErrors as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Student Name</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Student ID</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Programme</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Award</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Grade</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Year</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($preview as $student)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-800 dark:text-gray-200">{{ $student['student_name'] }}</td>
                                <td class="px-4 py-2 text-sm text-gray-800 dark:text-gray-200">{{ $student['student_id_number'] }}</td>
                                <td class="px-4 py-2 text-sm text-gray-800 dark:text-gray-200">{{ $student['programme'] }}</td>
                                <td class="px-4 py-2 text-sm text-gray-800 dark:text-gray-200">{{ $student['award'] }}</td>
                                <td class="px-4 py-2 text-sm text-gray-800 dark:text-gray-200">{{ $student['grade'] }}</td>
                                <td class="px-4 py-2 text-sm text-gray-800 dark:text-gray-200">{{ $student['graduation_year'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex gap-3">
                <x-button wire:click="submitBatch" type="primary">
                    Create Batch
                </x-button>
            </div>
        </div>
    @else
        <form wire:submit="processFile" class="space-y-4">
            @csrf

            @if($errors->any() || count($errors) > 0)
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                    <ul class="list-disc list-inside text-sm text-red-600 dark:text-red-400">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="label" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Batch Label (Optional)
                </label>
                <input type="text" id="label" wire:model="label"
                       class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="e.g., 2024 Graduation Batch">
            </div>

            <div>
                <label for="requiredSignatures" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Required Signatures (Multi-Sig)
                </label>
                <select id="requiredSignatures" wire:model="requiredSignatures"
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1">1 (Single approval)</option>
                    <option value="2">2 signers</option>
                    <option value="3">3 signers</option>
                    <option value="4">4 signers</option>
                    <option value="5">5 signers</option>
                </select>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    If more than 1, multiple signers must approve before certificates are issued.
                </p>
            </div>

            <div>
                <label for="file" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    Upload CSV File
                </label>
                <input type="file" id="file" wire:model="file"
                       class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       accept=".csv,.xlsx">
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Required columns: student_name, student_id_number, programme, award, grade, graduation_year
                </p>
            </div>

            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4">
                <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">CSV Template Format</h3>
                <pre class="text-xs text-gray-600 dark:text-gray-400 overflow-x-auto">
student_name,student_id_number,programme,award,grade,graduation_year
John Doe,STU/2024/001,Bachelor of Science in Computer Science,BSc,First Class,2024
Jane Smith,STU/2024/002,Bachelor of Arts in Economics,BA,Second Class,2024
                </pre>
            </div>

            <x-button type="primary" class="w-full" :disabled="$isUploading">
                @if($isUploading)
                    Processing...
                @else
                    Upload and Preview
                @endif
            </x-button>
        </form>
    @endif
</div>