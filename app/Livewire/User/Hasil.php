<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\PendaftaranMagang;
use Illuminate\Support\Facades\Auth;

class Hasil extends Component
{
    public function render()
    {
        $pendaftaran = PendaftaranMagang::where('user_id', Auth::id())->first();
        
        return view('livewire.user.hasil', compact('pendaftaran'))->layout('layouts.app');
    }
}
