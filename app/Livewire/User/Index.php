<?php

namespace App\Livewire\User;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $activeTab = 'users';

    // Role/permission state
    public $selectedRoleId = null;
    public $rolePermissions = [];
      public $openedRoleId = null;  // Track which role's permissions are open

    // Delete role
    public $confirmingDelete = false;
    public $roleIdToDelete;

    // Editing/creating role
    public $roles;
    protected $paginationTheme = 'tailwind';
    
    // Unified form properties
    public $showRoleForm = false;
    public $formTitle = 'Create Role';
    public $role = [
        'id' => null,
        'name' => ''
    ];

  // User-role assignment
    public $userRoles = [];
    public $selectedUser = null;
    public $showRoleModal = false;

    public function mount()
    {
        $this->loadRoles();
    }

    protected function loadRoles()
    {
        $this->roles = Role::with('permissions')->get();
    }
        public function toggleStatus($userId)
    {
        $user = User::findOrFail($userId);

        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        // Update the local users collection so UI refreshes
        $this->users = User::all();
    }

    /* -------------------------
       User role management
       ------------------------- */
    public function editUserRoles($userId)
    {
        $this->selectedUser = User::with('roles')->findOrFail($userId);
        $this->userRoles = $this->selectedUser->roles->pluck('id')->toArray();
        $this->showRoleModal = true;
    }
     public function closeRoleModal()
    {
        $this->showRoleModal = false;
        $this->reset(['selectedUser', 'userRoles']);
    }

    public function selectTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
        $this->reset(['openedRoleId', 'selectedRoleId', 'rolePermissions']); // Reset permission state
    }

    public function updateUserRoles()
    {
        $this->validate([
            'selectedUser' => 'required',
            'userRoles' => 'array',
        ]);

        $user = User::find($this->selectedUser->id);
        $roleNames = Role::whereIn('id', $this->userRoles)->pluck('name')->toArray();
        $user->syncRoles($roleNames);

        session()->flash('success', 'User roles updated successfully.');
        $this->closeRoleModal();
    }


    /* -------------------------
       Role form methods
       ------------------------- */
   public function showForm($roleId = null)
    {
        $this->resetFormValues();

        if ($roleId) {
            $role = Role::findOrFail($roleId);
            $this->formTitle = 'Edit Role';
            $this->role = [
                'id' => $role->id,
                'name' => $role->name
            ];
        } else {
            $this->formTitle = 'Create Role';
            $this->role = ['id' => null, 'name' => ''];
        }

        $this->showRoleForm = true;
    }

    public function hideRoleForm()
    {
        $this->showRoleForm = false;
        $this->resetFormValues();
    }

    protected function resetFormValues()
    {
        $this->role = ['id' => null, 'name' => ''];
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function saveRole()
    {
        $rules = [
            'role.name' => 'required|unique:roles,name,' . ($this->role['id'] ?? '') . ',id',
        ];

        $this->validate($rules);

        if ($this->role['id']) {
            $role = Role::findOrFail($this->role['id']);
            $role->update(['name' => $this->role['name']]);
            $message = 'Role updated successfully.';
        } else {
            Role::create(['name' => $this->role['name']]);
            $message = 'Role created successfully.';
        }

        $this->loadRoles();
        $this->hideRoleForm();
        session()->flash('success', $message);
    }

    /* -------------------------
       Role management
       ------------------------- */
    public function confirmRoleDelete($id)
    {
        $this->confirmingDelete = true;
        $this->roleIdToDelete = $id;
    }

    public function cancelDelete()
    {
        $this->confirmingDelete = false;
        $this->roleIdToDelete = null;
    }

    public function deleteRole()
    {
        $role = Role::findOrFail($this->roleIdToDelete);
        $role->delete();

        $this->confirmingDelete = false;
        $this->roleIdToDelete = null;
        $this->loadRoles();
        session()->flash('success', 'Role deleted successfully.');
    }
    /* -------------------------
       Permission management
       ------------------------- */
    public function toggleRolePermissions($roleId)
    {
        if ($this->openedRoleId === $roleId) {
            $this->openedRoleId = null;
            $this->selectedRoleId = null;
            $this->rolePermissions = [];
        } else {
            $this->openedRoleId = $roleId;
            $this->selectedRoleId = $roleId;
            
            $role = Role::findById($roleId);
            $this->rolePermissions = $role->permissions->pluck('id')->toArray();
        }
    }

    public function togglePermission($permissionId)
    {
        $role = Role::findById($this->selectedRoleId);

        if (in_array($permissionId, $this->rolePermissions)) {
            $role->revokePermissionTo($permissionId);
            $this->rolePermissions = array_diff($this->rolePermissions, [$permissionId]);
        } else {
            $role->givePermissionTo($permissionId);
            $this->rolePermissions[] = $permissionId;
        }

        $this->loadRoles(); // Refresh roles with permissions
    }

    public function render()
    {
       $users = User::query()
            ->when($this->search && $this->activeTab === 'users', function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%');
            })
            ->when($this->activeTab === 'users', function ($query) {
                $query->with('roles')->latest();
            })
            ->paginate(10);

        $permissions = Permission::all();
        return view('livewire.user.index', compact('users', 'permissions'))
            ->layout('layouts.app');
    }
}
