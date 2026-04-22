<?php

namespace App\Livewire\Institution;

use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class CertificateList extends Component
{
    use WithPagination;

    public string $search = '';

    public function render()
    {
        $user = Auth::user();
        $institution = $user->institution;

        $certificates = Certificate::query()
            ->where('institution_id', $institution->id)
            ->when($this->search, fn ($query) => $query->where(function ($q) {
                $q->where('student_name', 'LIKE', "%{$this->search}%")
                    ->orWhere('student_id_number', 'LIKE', "%{$this->search}%")
                    ->orWhere('certificate_hash', 'LIKE', "%{$this->search}%");
            }))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('livewire.institution.certificate-list', [
            'certificates' => $certificates,
        ]);
    }
}
