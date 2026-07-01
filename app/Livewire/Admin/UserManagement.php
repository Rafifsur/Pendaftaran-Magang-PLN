<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\AdminActivity;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = 'all';
    public $statusFilter = 'all';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $perPage = 10;
    
    public $showModal = false;
    public $modalType = 'create'; // 'create', 'edit', 'view'
    public $selectedUser = null; 
    
    // Form fields
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'user';
    public $is_active = true;

    protected $queryString = [
        'search' => ['except' => ''],
        'roleFilter' => ['except' => 'all'],
        'statusFilter' => ['except' => 'all'],
        'sortBy' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    // ATURAN VALIDASI SEBAGAI METODE rules()
    protected function rules() // <-- DIUBAH MENJADI METODE
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->selectedUser ? $this->selectedUser->id : null),
            ],
            'role' => ['required', Rule::in(['user', 'admin', 'superadmin'])],
            'password' => $this->modalType === 'create' ? 'required|string|min:8|confirmed' : 'nullable|string|min:8|confirmed',
            'is_active' => 'boolean',
        ];
    }

    public function mount()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedRoleFilter()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function openModal($type, $id = null)
    {
        // Prevent admin role from opening create/edit modals (view-only)
        if (Auth::user() && Auth::user()->role === 'admin' && in_array($type, ['create', 'edit'])) {
            session()->flash('error', 'Anda tidak memiliki izin untuk mengubah data pengguna.');
            return;
        }

        $this->modalType = $type;
        $this->resetValidation();
        $this->reset(['password', 'password_confirmation']); 

        if ($type === 'create') {
            $this->resetForm();
        } elseif ($id) {
            $this->selectedUser = User::find($id);
            if ($this->selectedUser) {
                $this->name = $this->selectedUser->name;
                $this->email = $this->selectedUser->email;
                $this->role = $this->selectedUser->role;
                $this->is_active = $this->selectedUser->is_active;
            } else {
                session()->flash('error', 'User tidak ditemukan.');
                $this->showModal = false;
                return;
            }
        }
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedUser = null;
        $this->resetForm();
        $this->resetValidation();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->role = 'user';
        $this->is_active = true;
        $this->selectedUser = null;
    }

    public function createUser()
    {
        // Only allow creating users if current user is not an 'admin' (view-only)
        if (Auth::user() && Auth::user()->role === 'admin') {
            session()->flash('error', 'Anda tidak memiliki izin untuk membuat pengguna.');
            return;
        }

        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'is_active' => $this->is_active,
        ]);

        if (class_exists(AdminActivity::class) && method_exists(AdminActivity::class, 'log')) {
            AdminActivity::log(
                'create_user',
                Auth::id(),
                $user,
                "Created user: {$user->name}"
            );
        }

        $this->closeModal();
        session()->flash('success', 'User berhasil dibuat!');
        $this->resetPage();
    }

    public function updateUser()
    {
        // Prevent admins from updating users
        if (Auth::user() && Auth::user()->role === 'admin') {
            session()->flash('error', 'Anda tidak memiliki izin untuk mengubah pengguna.');
            return;
        }

        // Aturan validasi email harus mengabaikan email user yang sedang diedit
        // Panggil metode rules() untuk mendapatkan aturan validasi terbaru
        $rules = $this->rules(); // <-- Panggil metode rules()
        
        // Jika password tidak diisi, hapus aturan validasi password dari array $rules
        if (empty($this->password)) {
            unset($rules['password']); // <-- Gunakan $rules lokal
        }

        $this->validate($rules); // <-- Gunakan $rules lokal untuk validasi

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'is_active' => $this->is_active,
        ];

        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        $this->selectedUser->update($data);

        if (class_exists(AdminActivity::class) && method_exists(AdminActivity::class, 'log')) {
            AdminActivity::log(
                'update_user',
                Auth::id(),
                $this->selectedUser,
                "Updated user: {$this->selectedUser->name}"
            );
        }

        $this->closeModal();
        session()->flash('success', 'User berhasil diupdate!');
        $this->resetPage();
    }

    public function toggleUserStatus($userId)
    {
        // Prevent admins from toggling status
        if (Auth::user() && Auth::user()->role === 'admin') {
            session()->flash('error', 'Anda tidak memiliki izin untuk mengubah status pengguna.');
            return;
        }

        $user = User::findOrFail($userId);

        if (Auth::id() === $user->id && $user->role === 'superadmin') {
            session()->flash('error', 'Superadmin tidak bisa menonaktifkan akunnya sendiri.');
            return;
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        session()->flash('success', "User {$user->name} berhasil di{$status}!");
        if (class_exists(AdminActivity::class) && method_exists(AdminActivity::class, 'log')) {
            AdminActivity::log('toggle_user_status', Auth::id(), $user, "User {$user->name} {$status}");
        }
    }

    public function deleteUser($userId)
    {
        // Prevent admins from deleting users
        if (Auth::user() && Auth::user()->role === 'admin') {
            session()->flash('error', 'Anda tidak memiliki izin untuk menghapus pengguna.');
            return;
        }

        $user = User::findOrFail($userId);
        
        if (Auth::id() === $user->id) {
            session()->flash('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
            return;
        }
        if (Auth::user()->role === 'admin' && $user->role === 'superadmin') {
            session()->flash('error', 'Anda tidak memiliki izin untuk menghapus Superadmin.');
            return;
        }
        if ($user->role === 'superadmin' && Auth::user()->role !== 'superadmin') {
            session()->flash('error', 'Hanya Superadmin yang dapat menghapus Superadmin lain.');
            return;
        }

        $userName = $user->name;
        $user->delete();
        session()->flash('success', "User {$userName} berhasil dihapus!");
        if (class_exists(AdminActivity::class) && method_exists(AdminActivity::class, 'log')) {
            AdminActivity::log('delete_user', Auth::id(), null, "Deleted user: {$userName}");
        }
        $this->resetPage();
    }

    private function getUsers()
    {
        return User::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->roleFilter !== 'all', function ($query) {
                $query->where('role', $this->roleFilter);
            })
            ->when($this->statusFilter !== 'all', function ($query) {
                $query->where('is_active', $this->statusFilter === 'active');
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);
    }

    public function render()
    {
        $users = $this->getUsers();
        $availableRoles = ['user', 'admin', 'superadmin']; 

        $stats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'admins' => User::whereIn('role', ['admin', 'superadmin'])->count(),
            'users' => User::where('role', 'user')->count(),
        ];

        return view('livewire.admin.user-management', [
            'users' => $users,
            'stats' => $stats,
            'availableRoles' => $availableRoles,
        ])->layout('layouts.admin');
    }
}
