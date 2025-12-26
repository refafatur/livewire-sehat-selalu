<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Loket;
use App\Models\Antrian;

class PetugasLoket extends Component
{
    public $lokets;
    public $selectedLoketId = null;
    public $waiting = [];
    public $called = null;

    public function mount()
    {
        $this->lokets = Loket::orderBy('nama_loket')->get();
    }

    public function render()
    {
        $this->loadLists();
        return view('livewire.petugas-loket');
    }

    public function loadLists()
    {
        if ($this->selectedLoketId) {
            $this->waiting = Antrian::where('loket_id', $this->selectedLoketId)
                ->where('status', 'menunggu')
                ->orderBy('created_at')
                ->get();

            $this->called = Antrian::where('loket_id', $this->selectedLoketId)
                ->where('status', 'dipanggil')
                ->orderByDesc('waktu_panggil')
                ->first();
        } else {
            $this->waiting = [];
            $this->called = null;
        }
    }

    public function selectLoket($loketId)
    {
        $this->selectedLoketId = $loketId;
        $this->loadLists();
    }

    public function panggil($antrianId)
    {
        $antrian = Antrian::find($antrianId);
        if (!$antrian) {
            session()->flash('error', 'Antrian tidak ditemukan.');
            return;
        }

        if ($antrian->loket_id != $this->selectedLoketId) {
            session()->flash('error', 'Antrian ini bukan untuk loket Anda.');
            return;
        }

        // Check if there's already an active call for this loket
        $existingCall = Antrian::where('loket_id', $this->selectedLoketId)
            ->where('status', 'dipanggil')
            ->first();
            
        if ($existingCall) {
            session()->flash('error', 'Masih ada antrian yang sedang dipanggil.');
            return;
        }

        $antrian->status = 'dipanggil';
        $antrian->waktu_panggil = now();
        $antrian->save();

        session()->flash('success', 'Antrian berhasil dipanggil.');
        $this->loadLists();
        $this->dispatch('antrianUpdated');
    }

    public function selesai($antrianId)
    {
        $antrian = Antrian::find($antrianId);
        if (!$antrian) {
            session()->flash('error', 'Antrian tidak ditemukan.');
            return;
        }

        if ($antrian->loket_id != $this->selectedLoketId) {
            session()->flash('error', 'Antrian ini bukan untuk loket Anda.');
            return;
        }

        if ($antrian->status !== 'dipanggil') {
            session()->flash('error', 'Antrian harus berstatus dipanggil untuk bisa diselesaikan.');
            return;
        }

        $antrian->status = 'selesai';
        $antrian->save();

        session()->flash('success', 'Antrian berhasil diselesaikan.');
        $this->loadLists();
        $this->dispatch('antrianUpdated');
    }

    public function panggilUlang($antrianId)
    {
        $antrian = Antrian::find($antrianId);
        if (!$antrian) {
            session()->flash('error', 'Antrian tidak ditemukan.');
            return;
        }

        if ($antrian->loket_id != $this->selectedLoketId) {
            session()->flash('error', 'Antrian ini bukan untuk loket Anda.');
            return;
        }

        if ($antrian->status !== 'dipanggil') {
            session()->flash('error', 'Antrian harus berstatus dipanggil untuk bisa dipanggil ulang.');
            return;
        }

        // Update waktu_panggil untuk memicu suara di halaman display
        $antrian->waktu_panggil = now();
        $antrian->save();

        session()->flash('success', 'Antrian berhasil dipanggil ulang.');
        $this->loadLists();
        $this->dispatch('antrianUpdated');
    }
}