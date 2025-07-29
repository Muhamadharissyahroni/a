<div>
  <!-- Header with Mascot & Greeting -->
  <header class="bg-yellow-200 p-4 rounded-2xl shadow-lg flex items-center justify-between">
    <div class="flex items-center gap-3">
      <!-- Mascot Avatar -->
      <img src="/assets/kiki-kancil.png" alt="Kiki si Kancil" class="w-12 h-12 rounded-full" />
      <!-- Greeting -->
      <div class="text-xl font-bold text-gray-700">Halo, Dita!</div>
    </div>
    <!-- Theme Selector -->
    <select class="bg-white p-1 rounded-lg shadow-inner">
      <option>Pesta Pelangi</option>
      <option>Ruang Angkasa</option>
      <option>Petualangan Hutan</option>
    </select>
  </header>

  <div class="container flex flex-col gap-6 px-2 mt-6">
    <!-- Quick-Action Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <a href="#" class="card bg-blue-100 shadow-xl p-4 text-center rounded-2xl hover:scale-105 transform transition">
        <div class="text-3xl">📚</div>
        <div class="mt-2 font-semibold">Pelajaran Hari Ini</div>
      </a>
      <a href="#" class="card bg-green-100 shadow-xl p-4 text-center rounded-2xl hover:scale-105 transform transition">
        <div class="text-3xl">✏️</div>
        <div class="mt-2 font-semibold">Tugas & Kuis</div>
      </a>
      <a href="#" class="card bg-pink-100 shadow-xl p-4 text-center rounded-2xl hover:scale-105 transform transition">
        <div class="text-3xl">🎮</div>
        <div class="mt-2 font-semibold">Permainan Edukasi</div>
      </a>
      <a href="#" class="card bg-purple-100 shadow-xl p-4 text-center rounded-2xl hover:scale-105 transform transition">
        <div class="text-3xl">📅</div>
        <div class="mt-2 font-semibold">Kalender Kegiatan</div>
      </a>
    </div>

    <!-- Progress Tracker -->
    <div class="card bg-white shadow-md p-4 rounded-2xl">
      <h3 class="font-semibold text-lg mb-2">Progress Belajar</h3>
      <progress class="progress w-full" value="3" max="5"></progress>
      <div class="mt-2 text-sm text-gray-600">3/5 Pelajaran Selesai</div>
      <div class="mt-1 flex items-center gap-1">
        <span>Medali:</span>
        <span>🏅🏅🏅</span>
      </div>
    </div>

    <!-- Notifikasi -->
    <div class="card bg-white shadow-md p-4 rounded-2xl">
      <h3 class="font-semibold text-lg mb-2 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        Notifikasi
      </h3>
      <ul class="list-disc list-inside text-gray-700">
        <li>Matematika: Deadline 1 hari lagi ⏰</li>
        <li>Bahasa Indonesia: Tugas baru diunggah ✉️</li>
      </ul>
    </div>

    <!-- Footer Quote -->
    <footer class="text-center text-gray-500 mt-4">
      “Belajar + Bermain = Hebat!”
    </footer>
  </div>
</div>
