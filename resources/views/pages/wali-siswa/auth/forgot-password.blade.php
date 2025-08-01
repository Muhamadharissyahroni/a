<?php

use Illuminate\Support\Facades\Password;
use Livewire\Volt\Component;

new class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::broker('umkm')->sendResetLink($this->only('email'));

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div class="card-body">
    <title>Lupa Password - {{ config('app.name', 'Laravel') }}</title>
    <h2 class="card-title text-success">
      <i class="fa fa-store"></i>Lupa Password
    </h2>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Lupa password? tidak perlu khawatir. Kami akan mengirimkan tautan untuk mengatur ulang password Anda') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email"
                class="block mt-1 w-full {{ $errors->has('email') ? 'input-error' : '' }}" type="email" name="email"
                required autofocus :placeholder="__('Kirimkan Email Anda')" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex flex-col gap-2 items-center justify-end mt-4">
            <x-primary-button class="w-full">
                {{ __('Kirimkan Email') }}
            </x-primary-button>
            <div class="link link-hover flex-1 items-center gap-1" href="{{ route('umkm.login') }}" wire:navigate>
                <button class="btn btn-ghost btn-circle btn-sm"><i class="fa fa-arrow-left"></i></button>
                <span>{{ __('Kembali Login') }}</span>
            </div>
        </div>
    </form>
</div>
