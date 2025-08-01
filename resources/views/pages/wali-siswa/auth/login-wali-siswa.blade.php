<?php

use App\Geomlive\Utils\Forms\WaliSiswa\LoginForm;
use Livewire\Volt\Component;

new class extends Component {
    public LoginForm $form;

    public $passwordVisible = false;

    public function login()
    {
        $this->validate();

        $this->form->authenticate();

        session()->regenerate();

        $this->redirectIntended(default: route('wali-siswa.dashboard', absolute: false), navigate: true);
    }

    public function togglePasswordVisibility()
    {
        $this->passwordVisible = !$this->passwordVisible;
    }
}; ?>

<div class="card-body">
  <title>Login Wali Siswa - {{ config('app.name', 'Laravel') }}</title>
  <form wire:submit.prevent="login">
    <h2 class="card-title text-primary text-center w-full flex items-center justify-center">
      Login Wali Siswa
    </h2>
    <!-- Email Address -->
    <div class="form-control">
      <x-input-label for="email" :value="__('Email')" />
      <x-text-input wire:model="form.email" id="email"
        class="block mt-1 w-full {{ $errors->has('form.email') ? 'input-error' : '' }}" type="text" name="email"
        required autofocus autocomplete="email" :placeholder="__('Masukan Email Anda')" />
      <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
    </div>
    <!-- Password -->
    <div class="form-control my-3">
      <x-input-label for="password" :value="__('Password')" />
      <label class="input input-bordered flex items-center gap-2">
        <input wire:model="form.password" id="password"
          class="block mt-1 w-full  {{ $errors->has('form.password') ? 'input-error' : '' }}"
          type="{{ $this->passwordVisible ? 'text' : 'password' }}" name="password" required
          autocomplete="current-password" placeholder="Masukan Password Anda" />
        <button type="button" wire:click="togglePasswordVisibility">
          <i class="fa {{ $this->passwordVisible ? 'fa-eye' : 'fa-eye-slash' }}"></i>
        </button>
      </label>
      <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
    </div>

    <!-- Remember Me -->
    <div class="form-control my-3">
      <div class="flex justify-between items-center">
        <label for="remember" class="inline-flex items-center cursor-pointer">
          <input wire:model="form.remember" id="remember" type="checkbox" class="checkbox checkbox-warning checkbox-xs"
            name="remember">
          <span class="ms-2 text-sm text-gray-600">{{ __('Ingat Saya') }}</span>
        </label>
        @if (Route::has('wali-siswa.password.request'))
          <a class="link link-hover text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            href="{{ route('wali-siswa.password.request') }}" wire:navigate>
            {{ __('Lupa Password?') }}
          </a>
        @endif
      </div>
    </div>

    <div class="flex items-center justify-end ">
      <x-primary-button class="w-full">
        {{ __('Log in') }}
      </x-primary-button>
    </div>
    <div class="text-center mt-4">
      <span>Belum Punya Akun ?</span>
      <a href="{{ route('wali-siswa.register') }}" wire:navigate class="link link-hover link-primary text-sm">
        Daftar Sekarang
      </a>
    </div>
  </form>
</div>
