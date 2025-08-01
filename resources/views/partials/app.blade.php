<x-layouts.base>
  @php
    $auth_check_admin = auth('admin')->check() && request()->routeIs('admin.*');
    $auth_check_wali = auth('wali_siswa')->check() && request()->routeIs('wali-siswa.*');
    $landing_page = request()->routeIs('landing') || request()->routeIs('landing.*');
    $login_page_admin = request()->routeIs('admin.login');
    $login_page_wali_siswa =
        request()->routeIs('wali-siswa.register') ||
        request()->routeIs('wali-siswa.login') ||
        request()->routeIs('wali-siswa.password.request') ||
        request()->routeIs('wali-siswa.password.reset');
  @endphp
  @if ($auth_check_admin)
    <div class="drawer lg:drawer-open">
      <input id="my-drawer-3" type="checkbox" class="drawer-toggle" />
      <div class="drawer-content flex flex-col">
        <!-- Navbar -->
        @include('layouts.topbar')
        <!-- Page content here -->
        <main class="container px-4">
          {{ $slot }}
        </main>
      </div>
      <!-- Sidebar content here -->
      @include('layouts.sidenav')
    </div>
  @elseif ($auth_check_wali)
    {{ $slot }}
  @elseif ($landing_page)
    <div class="min-h-screen flex flex-col">
      <div class="flex-grow">
        {{ $slot }}
      </div>
      <footer class="bg-base-300 py-6">
        <div class="container mx-auto px-4 text-center">
          <p class="text-sm">&copy; {{ date('Y') }} {{ config('app.name') }}. Hak Cipta
            Dilindungi.</p>
        </div>
      </footer>
    </div>
  @elseif ($login_page_wali_siswa)
    <div class="flex items-center justify-center min-h-screen bg-base-200 {{ request()->routeIs('wali-siswa.login') ? 'pt-2 sm:pt-0' : 'py-6' }}">
      <div class="card w-full {{ request()->routeIs('wali-siswa.login') ? 'max-w-md' : 'max-w-3xl' }} shrink-0 shadow-2xl bg-base-100">
      {{ $slot }}
      </div>
    </div>
  @elseif ($login_page_admin)
    <div class="min-h-screen flex flex-col justify-center items-center pt-2 sm:pt-0 backdrop-blur">
      <div>
        <a href="/" wire:navigate>
          <div class="flex justify-center items-center gap-2 flex-col">
            <img src="{{ asset('assets/img/logo.png') }}" class="w-[100px]" alt="">
            <h1
              {{ $attributes->merge(['class' => 'text-3xl font-extrabold uppercase leading-tight bg-gradient-to-b from-blue-400 to-blue-600 bg-clip-text text-transparent drop-shadow']) }}>
              {{ str_replace('-', ' ', config('app.name', 'Laravel')) }}
            </h1>
          </div>
        </a>
      </div>
      <div class="w-full card sm:max-w-md mt-6 bg-base-100 shadow-xl lg:rounded-badge overflow-hidden ">
        {{ $slot }}
      </div>
    </div>
  @endif
</x-layouts.base>
