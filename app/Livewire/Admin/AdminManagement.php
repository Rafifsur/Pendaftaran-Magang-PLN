<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\AdminActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = 'all';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    
    public $showModal = false;
    public $modalType = 'create';
    public $selectedAdmin = null;
    
    // Form fields
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'admin';
    public $permissions = [];
    public $is_active = true;
    
    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
        'role' => 'required|in:admin,superadmin',
        'is_active' => 'boolean',
    ];

    public function mount()
    {
        // Hanya SuperAdmin yang bisa akses
        if (Auth::user()->id !== 3) {
            abort(403, 'Unauthorized access');
        }
        $this->resetPage();
    }

    public function render()
    {
        $admins = User::whereIn('role', ['admin', 'superadmin'])
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->roleFilter !== 'all', function($query) {
                $query->where('role', $this->roleFilter);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);

        $stats = [
            'total_admins' => User::whereIn('role', ['admin', 'superadmin'])->count(),
            'active_admins' => User::whereIn('role', ['admin', 'superadmin'])->where('is_active', true)->count(),
            'superadmins' => User::where('role', 'superadmin')->count(),
            'recent_activities' => AdminActivity::latest()->take(5)->get(),
        ];

        return view('livewire.admin.admin-management', [
            'admins' => $admins,
            'stats' => $stats
        ])->layout('layouts.admin');
    }

    public function createAdmin()
    {
        $this->validate();

        $admin = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'is_active' => $this->is_active,
        ]);

        AdminActivity::log(
            'create_admin',
            Auth::id(),
            $admin,
            "Created new admin: {$admin->name}"
        );

        $this->closeModal();
        session()->flash('success', 'Admin berhasil dibuat!');
    }

    public function updateAdmin()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $this->selectedAdmin,
            'role' => 'required|in:admin,superadmin',
            'is_active' => 'boolean',
        ];

        $this->validate($rules);

        $admin = User::find($this->selectedAdmin);
        $admin->update([
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'is_active' => $this->is_active,
        ]);

        AdminActivity::log(
            'update_admin',
            Auth::id(),
            $admin,
            "Updated admin: {$admin->name}"
        );

        $this->closeModal();
        session()->flash('success', 'Admin berhasil diupdate!');
    }

    public function promoteToSuperAdmin($adminId)
    {
        if (Auth::user()->id !== 3) {
            session()->flash('error', 'Hanya Super Admin yang dapat melakukan ini!');
            return;
        }

        $admin = User::find($adminId);
        $admin->update(['role' => 'superadmin']);

        AdminActivity::log(
            'promote_admin',
            Auth::id(),
            $admin,
            "Promoted {$admin->name} to Super Admin"
        );

        session()->flash('success', 'Admin berhasil dipromosikan ke Super Admin!');
    }

    public function demoteAdmin($adminId)
    {
        if (Auth::user()->id !== 3) {
            session()->flash('error', 'Hanya Super Admin yang dapat melakukan ini!');
            return;
        }

        // Prevent demoting self
        if ($adminId == Auth::id()) {
            session()->flash('error', 'Tidak dapat menurunkan pangkat diri sendiri!');
            return;
        }

        $admin = User::find($adminId);
        $admin->update(['role' => 'admin']);

        AdminActivity::log(
            'demote_admin',
            Auth::id(),
            $admin,
            "Demoted {$admin->name} from Super Admin"
        );

        session()->flash('success', 'Super Admin berhasil diturunkan ke Admin!');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['selectedAdmin', 'name', 'email', 'password', 'password_confirmation', 'role', 'permissions', 'is_active']);
    }

    public function openModal($type, $adminId = null)
    {
        $this->modalType = $type;
        $this->selectedAdmin = $adminId;
        
        // Reset form untuk create
        if ($type === 'create') {
            $this->reset(['name', 'email', 'password', 'password_confirmation', 'role', 'permissions']);
            $this->is_active = true;
            $this->role = 'admin';
        }

        if ($type === 'edit' && $adminId) {
            $admin = User::find($adminId);
            $this->name = $admin->name;
            $this->email = $admin->email;
            $this->role = $admin->role;
            $this->is_active = $admin->is_active ?? true;
        }

        $this->showModal = true;
    }

    public function updatedSortBy()
    {
        $this->resetPage();
    }

    public function updatedSortDirection()
    {
        $this->resetPage();
    }

    public function updatedRoleFilter()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }
}
