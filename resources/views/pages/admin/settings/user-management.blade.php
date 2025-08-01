<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use App\Models\UsersAdmin;
use App\Models\DaftarSd;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Masmerise\Toaster\Toastable;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

new class extends Component {
    use WithPagination, WithFileUploads, Toastable;

    // Properti untuk form "Tambah User"
    public ?int $sd_id = null;
    public string $role = 'operator';
    public string $password = '';
    public string $password_confirmation = '';
    public $profile_picture;

    // Properti untuk modal "Edit User"
    public ?UsersAdmin $editingUser = null;
    public string $editingFullName = '';
    public string $editingUsername = '';
    public string $editingRole = '';
    public string $editingPassword = '';
    public string $editingPassword_confirmation = '';
    public $newProfilePicture;

    // Properti untuk modal "Reset Password"
    public ?UsersAdmin $resetingUser = null;
    public string $resetPassword = '';
    public string $resetPassword_confirmation = '';

    public bool $showEditModal = false;
    public bool $showResetPasswordModal = false;

    // Aturan validasi untuk berbagai form
    protected function rules()
    {
        if ($this->showEditModal) {
            return [
                'editingFullName' => ['required', 'string', 'max:255'],
                'editingUsername' => ['required', 'string', 'max:50', Rule::unique('users_admin', 'username')->ignore($this->editingUser->id)],
                'editingRole' => ['required', Rule::in(['admin', 'operator'])],
                'editingPassword' => ['nullable', 'string', 'confirmed', Password::min(6)],
                'newProfilePicture' => ['nullable', 'image', 'max:5120'],
            ];
        }

        if ($this->showResetPasswordModal) {
            return [
                'resetPassword' => ['required', 'string', 'confirmed', Password::min(6)],
            ];
        }

        return [
            'sd_id' => ['required', 'integer', 'exists:daftar_sds,id', Rule::unique('users_admin', 'sd_id')],
            'role' => ['required', Rule::in(['admin', 'operator'])],
            'password' => ['required', 'string', 'confirmed', Password::min(6)],
            'profile_picture' => ['nullable', 'image', 'max:5120'],
        ];
    }

    public function saveUser()
    {
        $validated = $this->validate();
        $sekolah = DaftarSd::find($validated['sd_id']);
        if (!$sekolah) {
            $this->error('Sekolah yang dipilih tidak valid.');
            return;
        }

        $filePath = $this->profile_picture?->store('profile-pictures', 'public');

        UsersAdmin::create([
            'sd_id' => $sekolah->id,
            'full_name' => $sekolah->nama_sd,
            'username' => Str::slug($sekolah->nama_sd),
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'profile_picture_url' => $filePath,
        ]);
        $this->success('Akun untuk ' . $sekolah->nama_sd . ' berhasil dibuat!');
        $this->reset('sd_id', 'role', 'password', 'password_confirmation', 'profile_picture');
    }

    public function edit(UsersAdmin $user)
    {
        $this->editingUser = $user;
        $this->editingFullName = $user->full_name;
        $this->editingUsername = $user->username;
        $this->editingRole = $user->role;
        $this->newProfilePicture = null;
        $this->reset('editingPassword', 'editingPassword_confirmation');
        $this->resetErrorBag();
        $this->showEditModal = true;
    }

    public function updateUser()
    {
        $validated = $this->validate();

        $this->editingUser->full_name = $validated['editingFullName'];
        $this->editingUser->username = $validated['editingUsername'];
        $this->editingUser->role = $validated['editingRole'];

        if ($this->newProfilePicture) {
            if ($this->editingUser->profile_picture_url) {
                Storage::disk('public')->delete($this->editingUser->profile_picture_url);
            }
            $this->editingUser->profile_picture_url = $this->newProfilePicture->store('profile-pictures', 'public');
        }

        if ($validated['editingPassword']) {
            $this->editingUser->password = Hash::make($validated['editingPassword']);
        }
        $this->editingUser->save();
        $this->success('Data user berhasil diperbarui!');
        $this->showEditModal = false;
    }

    public function resetPwd(UsersAdmin $user)
    {
        $this->resetingUser = $user;
        $this->reset('resetPassword', 'resetPassword_confirmation');
        $this->resetErrorBag();
        $this->showResetPasswordModal = true;
    }

    public function doResetPassword()
    {
        $validated = $this->validate();
        $this->resetingUser->update(['password' => Hash::make($validated['resetPassword'])]);
        $this->success("Password untuk user {$this->resetingUser->username} berhasil direset!");
        $this->showResetPasswordModal = false;
    }

    public function delete(UsersAdmin $user)
    {
        if ($user->profile_picture_url) {
            Storage::disk('public')->delete($user->profile_picture_url);
        }
        $user->delete();
        $this->success('User berhasil dihapus!');
    }

    public function with(): array
    {
        return [
            'users' => UsersAdmin::with('daftarSd')
                ->where('id', '!=', auth('admin')->user()->id)
                ->orderBy('full_name')
                ->paginate(10),
            'availableSchools' => DaftarSd::whereDoesntHave('usersAdmin')->orderBy('nama_sd')->get(),
            'totalSchools' => DaftarSd::count(),
        ];
    }
}; ?>

<div>
  <div class="space-y-6">
    {{-- BAGIAN 1: FORM BUAT AKUN BARU --}}
    <div class="card bg-base-100 shadow">
      <div class="card-body">
        <h2 class="card-title text-lg"><i class="fa fa-user-plus mr-2"></i>Buat Akun Untuk Sekolah</h2>

        @if ($totalSchools === 0)
          <div class="alert alert-warning">
            <i class="fa fa-exclamation-triangle"></i>
            <div>
              <span>Belum ada data sekolah yang terdaftar.</span>
              <div class="text-xs">
                Silakan tambahkan data sekolah pada tab
                <a href="#" wire:click.prevent="$parent.switchTab('school')"
                  class="font-bold underline hover:text-blue-700">List Sekolah</a>
                terlebih dahulu sebelum membuat akun.
              </div>
            </div>
          </div>
        @elseif ($availableSchools->isNotEmpty())
          <form wire:submit="saveUser">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              <div class="md:col-span-1 flex flex-col items-center justify-center space-y-2">
                <label class="label cursor-pointer" for="profile_picture"><span class="label-text font-semibold">Foto
                    Profil (Opsional)</span></label>
                <div class="relative w-40 h-40">
                  <div class="w-40 h-40 rounded-full overflow-hidden bg-gray-200 border shadow">
                    @if ($profile_picture)
                      <img src="{{ $profile_picture->temporaryUrl() }}" alt="Avatar Preview"
                        class="w-full h-full object-cover">
                    @else
                      <img
                        src="https://ui-avatars.com/api/?name={{ urlencode($sd_id ? $availableSchools->firstWhere('id', $sd_id)->nama_sd ?? 'S' : 'S') }}&background=random&color=fff"
                        class="w-full h-full object-cover" alt="Default Avatar">
                    @endif
                  </div>
                  <label for="profile_picture"
                    class="w-10 h-10 flex items-center justify-center absolute bottom-1 right-1 bg-white rounded-full border shadow p-1 cursor-pointer hover:bg-gray-100 transition"><i
                      class="fa fa-camera text-sm"></i></label>
                  <input wire:model="profile_picture" type="file" id="profile_picture" accept="image/*"
                    class="hidden">
                </div>
                @error('profile_picture')
                  <span class="text-sm text-error mt-1 block">{{ $message }}</span>
                @enderror
              </div>

              <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4 content-start">
                <div class="form-control md:col-span-2">
                  <label class="label"><span class="label-text">Pilih Sekolah</span></label>
                  <select class="select select-bordered" wire:model.live="sd_id" required>
                    <option value="" disabled selected>-- Pilih sekolah yang belum punya akun --</option>
                    @foreach ($availableSchools as $sekolah)
                      <option value="{{ $sekolah->id }}">{{ $sekolah->nama_sd }}</option>
                    @endforeach
                  </select>
                  @error('sd_id')
                    <span class="text-error text-xs mt-1">{{ $message }}</span>
                  @enderror
                </div>
                <div class="form-control md:col-span-2">
                  <label class="label"><span class="label-text">Role</span></label>
                  <select class="select select-bordered" wire:model="role" required>
                    <option value="operator">Operator</option>
                    <option value="admin">Admin</option>
                  </select>
                  @error('role')
                    <span class="text-error text-xs mt-1">{{ $message }}</span>
                  @enderror
                </div>
                <div class="form-control">
                  <label class="label"><span class="label-text">Password</span></label>
                  <input type="password" placeholder="Minimal 6 karakter" class="input input-bordered"
                    wire:model="password" required />
                  @error('password')
                    <span class="text-error text-xs mt-1">{{ $message }}</span>
                  @enderror
                </div>
                <div class="form-control">
                  <label class="label"><span class="label-text">Konfirmasi Password</span></label>
                  <input type="password" placeholder="Ulangi password" class="input input-bordered"
                    wire:model="password_confirmation" required />
                </div>
              </div>
            </div>
            <div class="card-actions justify-end mt-4">
              <button type="submit" class="btn btn-primary">
                <span wire:loading.remove wire:target="saveUser">Buat Akun</span>
                <span wire:loading wire:target="saveUser" class="loading loading-spinner"></span>
              </button>
            </div>
          </form>
        @else
          <div class="alert alert-success">
            <i class="fa fa-check-circle"></i>
            <span>Semua sekolah yang terdaftar sudah memiliki akun pengguna.</span>
          </div>
        @endif
      </div>
    </div>

    {{-- BAGIAN 2: DAFTAR AKUN --}}
    <div class="card bg-base-100 shadow">
      <div class="card-body">
        <h2 class="card-title text-lg"><i class="fa fa-users mr-2"></i>Daftar Akun Sistem</h2>
        <div class="overflow-x-auto mt-4">
          <table class="table table-zebra">
            <thead>
              <tr>
                <th>Nama Pengguna / Sekolah</th>
                <th>Role</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($users as $user)
                <tr wire:key="{{ $user->id }}">
                  <td>
                    <div class="flex items-center gap-3">
                      <div class="avatar">
                        <div class="mask mask-squircle w-12 h-12">
                          <img
                            src="{{ $user->profile_picture_url ? asset('storage/' . $user->profile_picture_url) : 'https://ui-avatars.com/api/?name=' . urlencode($user->full_name) . '&background=random' }}"
                            alt="Avatar" />
                        </div>
                      </div>
                      <div>
                        <div class="font-bold">{{ $user->full_name }}</div>
                        <div class="text-sm opacity-50">{{ $user->username }}</div>
                        <div class="text-xs text-info">{{ $user->daftarSd->nama_sd ?? 'Akun non-sekolah' }}</div>
                      </div>
                    </div>
                  </td>
                  <td><span class="badge badge-ghost badge-sm">{{ ucfirst($user->role) }}</span></td>
                  <td class="text-center">
                    <div class="flex justify-center gap-2">
                      <button class="btn btn-xs btn-outline btn-info" wire:click="edit({{ $user->id }})"
                        title="Edit User"><i class="fa fa-edit"></i></button>
                      <button class="btn btn-xs btn-outline btn-secondary" wire:click="resetPwd({{ $user->id }})"
                        title="Reset Password"><i class="fa fa-key"></i></button>
                      <button class="btn btn-xs btn-outline btn-error"
                        wire:confirm.prompt="Anda yakin ingin menghapus user {{ $user->full_name }}?.\nJika iya, ketik 'HAPUS' untuk konfirmasi.|HAPUS"
                        wire:click="delete({{ $user->id }})" title="Hapus User"><i
                          class="fa fa-trash"></i></button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="3" class="text-center">Tidak ada user admin atau operator.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="mt-4">{{ $users->links("pagination::daisyui") }}</div>
      </div>
    </div>
  </div>

  {{-- (BARU) MODAL UNTUK EDIT USER DENGAN MARYUI --}}
  <x-modal id="edit-user-modal" title="Edit User: {{ $editingFullName }}" :separator="true"
    wire:model="showEditModal">
    <p class="py-2 text-sm text-gray-500">
      Mengelola akun untuk: <span
        class="font-semibold">{{ $editingUser?->daftarSd?->nama_sd ?? 'Akun non-sekolah' }}</span>
    </p>
    <form wire:submit="updateUser" class="space-y-4">
      <div class="form-control">
        <label class="label"><span class="label-text">Nama Lengkap</span></label>
        <input type="text" class="input input-bordered @error('editingFullName') input-error @enderror"
          wire:model="editingFullName" />
        @error('editingFullName')
          <span class="text-error text-xs mt-1">{{ $message }}</span>
        @enderror
      </div>
      <div class="form-control">
        <label class="label"><span class="label-text">Username</span></label>
        <input type="text" class="input input-bordered @error('editingUsername') input-error @enderror"
          wire:model="editingUsername" />
        @error('editingUsername')
          <span class="text-error text-xs mt-1">{{ $message }}</span>
        @enderror
      </div>
      <div class="form-control">
        <label class="label"><span class="label-text">Role</span></label>
        <select class="select select-bordered @error('editingRole') select-error @enderror" wire:model="editingRole">
          <option value="operator">Operator</option>
          <option value="admin">Admin</option>
        </select>
        @error('editingRole')
          <span class="text-error text-xs mt-1">{{ $message }}</span>
        @enderror
      </div>
      <div class="form-control">
        <label class="label"><span class="label-text">Password Baru (Opsional)</span></label>
        <input type="password" placeholder="Isi untuk mengubah"
          class="input input-bordered @error('editingPassword') input-error @enderror" wire:model="editingPassword" />
        @error('editingPassword')
          <span class="text-error text-xs mt-1">{{ $message }}</span>
        @enderror
      </div>
      <div class="form-control">
        <label class="label"><span class="label-text">Konfirmasi Password Baru</span></label>
        <input type="password" placeholder="Ulangi password baru" class="input input-bordered"
          wire:model="editingPassword_confirmation" />
      </div>

      <div class="modal-action">
        <button type="button" class="btn" wire:click="$set('showEditModal', false)">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </x-modal>

  {{-- (BARU) MODAL UNTUK RESET PASSWORD DENGAN MARYUI --}}
  <x-modal id="reset-password-modal" title="Reset Password: {{ $resetingUser?->username }}" :separator="true"
    wire:model="showResetPasswordModal">
    <form wire:submit="doResetPassword" class="space-y-4">
      <div class="form-control">
        <label class="label"><span class="label-text">Password Baru</span></label>
        <input type="password" placeholder="Minimal 6 karakter"
          class="input input-bordered @error('resetPassword') input-error @enderror" wire:model="resetPassword"
          required />
        @error('resetPassword')
          <span class="text-error text-xs mt-1">{{ $message }}</span>
        @enderror
      </div>
      <div class="form-control">
        <label class="label"><span class="label-text">Konfirmasi Password Baru</span></label>
        <input type="password" placeholder="Ulangi password baru" class="input input-bordered"
          wire:model="resetPassword_confirmation" required />
      </div>

      <div class="modal-action">
        <button type="button" class="btn" wire:click="$set('showResetPasswordModal', false)">Batal</button>
        <button type="submit" class="btn btn-primary">Reset Password</button>
      </div>
    </form>
  </x-modal>

</div>
