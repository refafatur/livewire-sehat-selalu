<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Antrian;

class DisplayAntrian extends Component
{
    public $called = [];

    protected $listeners = ['antrianUpdated' => 'loadCalled'];

    public function mount()
    {
        $this->loadCalled();
    }

    public function loadCalled()
    {
        $this->called = Antrian::with('loket')
            ->where('status', 'dipanggil')
            ->orderBy('waktu_panggil', 'desc')
            ->get();
    }

    public function render()
    {
        return view('livewire.display-antrian');
    }
}
