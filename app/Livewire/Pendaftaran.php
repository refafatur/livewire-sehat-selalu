<?php

namespace App\Livewire;

use App\Models\Antrian;
use App\Models\Loket;
use Livewire\Component;

class Pendaftaran extends Component
{
    public $lastAntrian = null;

    public function mount()
    {
        //
    }

    public function render()
    {
        return view('livewire.pendaftaran', [
            'lokets' => Loket::all()
        ]);
    }

    public function daftar($loketId)
    {
        $loket = Loket::find($loketId);
        $latestAntrian = Antrian::where('loket_id', $loketId)
            ->whereDate('created_at', today())
            ->latest()
            ->first();

        $nomorUrut = $latestAntrian ? (int)substr($latestAntrian->nomor_antrian, 1) + 1 : 1;
        $nomorAntrian = $loket->kode . str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);

        $this->lastAntrian = Antrian::create([
            'loket_id' => $loketId,
            'nomor_antrian' => $nomorAntrian,
            'status' => 'menunggu'
        ]);

        $this->dispatch('printTicket', antrianId: $this->lastAntrian->id);
        
        session()->flash('message', "Nomor Antrian: {$nomorAntrian} - Loket: {$loket->nama_loket}");
    }

    public function printTicket($antrianId)
    {
        $antrian = Antrian::with('loket')->find($antrianId);
        return response()->view('livewire.print-ticket', ['antrian' => $antrian]);
    }
}