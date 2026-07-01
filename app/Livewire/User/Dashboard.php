<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\PendaftaranMagang;
use App\Models\TimelineMagang;
use App\Models\PersyaratanMagang;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public $user;
    public $pendaftaran;
    public $timeline;
    public $persyaratan;

    public function mount()
    {
        $this->user = Auth::user();
        
        // If user is not authenticated, redirect to login
        if (!$this->user) {
            return redirect()->route('login');
        }
        
        $this->pendaftaran = PendaftaranMagang::where('user_id', $this->user->id)->first();
        $this->timeline = TimelineMagang::orderBy('tanggal_mulai')->get();
        $this->persyaratan = PersyaratanMagang::orderBy('tanggal_dibuat', 'desc')->get();
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.user.dashboard')
            ->layout('layouts.app'); // Use layouts.app instead of components.layouts.app
    }
}