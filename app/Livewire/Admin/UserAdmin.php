<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Validate;

class UserAdmin extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind'; // agar pagination menggunakan Tailwind

    #[Validate('required|string|max:15')]
    public $name;

    #[Validate('required|email|unique:users,email')]
    public $email;

    #[Validate('required|string|min:3')]
    public $password;

    public $userId; // untuk edit
    public $isEdit = false; // untuk membedakan create & edit
    public $deleteId = null; // untuk konfirmasi delete
    public $search = ''; // untuk search

    // Reset pagination saat search berubah
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function resetForm()
    {
        $this->reset(['name', 'email', 'password', 'userId', 'isEdit']);
    }

    /* ================= CREATE ================= */
    public function save()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'role' => 'customer',
        ]);

        $this->resetForm();

        flash()->option('position', 'top-right')
            ->option('timeout', 3000)
            ->success('User berhasil ditambahkan!');
    }

    /* ================= EDIT & UPDATE ================= */
    public function edit($id)
    {
        $user = User::findOrFail($id);

        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = ''; // kosongkan password
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:15',
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'password' => 'nullable|string|min:3',
        ]);

        $user = User::findOrFail($this->userId);
        $user->name = $this->name;
        $user->email = $this->email;

        if (!empty($this->password)) {
            $user->password = bcrypt($this->password);
        }

        $user->save();

        $this->resetForm();

        flash()->option('position', 'top-right')
            ->option('timeout', 3000)
            ->success('User berhasil diupdate!');
    }

    /* ================= DELETE ================= */
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function deleteConfirmed()
    {
        $user = User::findOrFail($this->deleteId);
        $user->delete();

        if ($this->userId === $this->deleteId) {
            $this->resetForm();
        }

        $this->deleteId = null;

        flash()->option('position', 'top-right')
            ->option('timeout', 3000)
            ->success('User berhasil dihapus!');
    }

    /* ================= RENDER ================= */
    public function render()
    {
        $users = User::query()
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%"))
            ->latest()
            ->paginate(6);

        return view('livewire.admin.user-admin', [
            'users' => $users
        ])->layout('layouts.admin');
    }
}
