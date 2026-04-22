<?php

namespace App\Livewire\Institution;

use App\Services\CertificateService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class UploadBatch extends Component
{
    use WithFileUploads;

    public $file = null;

    public $label = '';

    public $requiredSignatures = 1;

    public bool $isUploading = false;

    public ?object $batch = null;

    public array $preview = [];

    public array $parseErrors = [];

    public bool $showPreview = false;

    protected function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:csv,xlsx', 'max:10240'],
            'label' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function render()
    {
        return view('livewire.institution.upload-batch');
    }

    public function processFile()
    {
        $this->validate();

        $this->isUploading = true;

        $user = Auth::user();
        $institution = $user->institution;

        if (! $institution || ! $institution->isApproved()) {
            $this->addError('institution', 'Your institution is not approved to issue certificates.');
            $this->isUploading = false;

            return;
        }

        $extension = $this->file->getClientOriginalExtension();

        if ($extension === 'csv') {
            $data = $this->parseCSV();
        } else {
            $this->addError('file', 'Excel files will be supported after installing maatwebsite/excel package.');
            $this->isUploading = false;

            return;
        }

        if (empty($data)) {
            $this->addError('file', 'No valid data found in the file.');
            $this->isUploading = false;

            return;
        }

        $this->preview = $data;
        $this->showPreview = true;
        $this->isUploading = false;
    }

    protected function parseCSV(): array
    {
        $handle = fopen($this->file->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $header = array_map('strtolower', array_map('trim', $header));

        $requiredFields = ['student_name', 'student_id_number', 'programme', 'award', 'grade', 'graduation_year'];
        foreach ($requiredFields as $field) {
            if (! in_array($field, $header)) {
                fclose($handle);
                $this->addError('file', "Missing required column: {$field}");

                return [];
            }
        }

        $data = [];
        $this->parseErrors = [];
        $rowNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;
            $row = array_map('trim', $row);

            if (count($row) < count($header)) {
                $this->errors[] = "Row {$rowNumber}: Missing fields";

                continue;
            }

            $item = array_combine($header, $row);

            $item['student_name'] = trim($item['student_name'] ?? '');
            $item['student_id_number'] = trim($item['student_id_number'] ?? '');

            if (empty($item['student_name'])) {
                $this->errors[] = "Row {$rowNumber}: Empty student name";

                continue;
            }

            if (empty($item['student_id_number'])) {
                $this->errors[] = "Row {$rowNumber}: Empty student ID";

                continue;
            }

            $data[] = $item;
        }

        fclose($handle);

        return $data;
    }

    public function submitBatch()
    {
        if (empty($this->preview)) {
            return;
        }

        $this->isUploading = true;

        $user = Auth::user();
        $institution = $user->institution;

        $certificateService = app(CertificateService::class);

        $this->batch = $certificateService->processBatch(
            $this->preview,
            $institution,
            $this->label ?: null,
            (int) $this->requiredSignatures
        );

        $originalName = $this->file->getClientOriginalName();
        Storage::disk('local')->put('batches/'.$this->batch->id.'/'.$originalName, file_get_contents($this->file->getRealPath()));

        $this->batch->update(['file_path' => $originalName]);

        $this->showPreview = false;
        $this->preview = [];
        $this->file = null;
        $this->label = '';
        $this->isUploading = false;
    }

    public function cancel()
    {
        $this->showPreview = false;
        $this->preview = [];
        $this->parseErrors = [];
        $this->file = null;
        $this->label = '';
    }
}
