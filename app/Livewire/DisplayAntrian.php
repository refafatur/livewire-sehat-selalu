<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Antrian;

class DisplayAntrian extends Component
{
    public $called = [];
    public $next = [];

    public function mount()
    {
        $this->loadCalled();
    }

    #[On('antrianUpdated')]
    public function loadCalled()
    {
        $this->called = Antrian::with('loket')
            ->where('status', 'dipanggil')
            ->orderBy('waktu_panggil', 'asc')
            ->get();

        $this->next = Antrian::with('loket')
            ->where('status', 'menunggu')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function render()
    {
        return view('livewire.display-antrian');
    }
}