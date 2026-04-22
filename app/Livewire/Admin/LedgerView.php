<?php

namespace App\Livewire\Admin;

use App\Models\Certificate;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class LedgerView extends Component
{
    public function render(): View
    {
        $certificates = Certificate::query()
            ->where('status', 'active')
            ->with('institution')
            ->orderBy('created_at', 'desc')
            ->get();

        $certificates = $certificates->map(function ($cert, $index) use ($certificates) {
            $cert->previous_hash = $index > 0
                ? $certificates[$index - 1]->certificate_hash
                : '0000000000000000000000000000000000000000000000000000000000000000';

            return $cert;
        });

        return view('livewire.admin.ledger', [
            'certificates' => $certificates,
        ]);
    }
}
