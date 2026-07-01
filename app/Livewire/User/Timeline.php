<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\TimelineMagang;

class Timeline extends Component
{
    public function render()
    {
        $timeline = TimelineMagang::orderBy('tanggal_mulai')->get();
        
        return view('livewire.user.timeline', compact('timeline'))->layout('layouts.app');
    }
}
