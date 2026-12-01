<x-guest-layout>
<div class="min-h-screen grid md:grid-cols-2 bg-[#f7f4ef]">
    <section class="hidden md:flex flex-col justify-between p-12 bg-[#253b3a] text-white">
        <div class="flex items-center gap-3"><span class="grid place-items-center h-11 w-11 rounded-xl bg-[#d4a47e] text-[#253b3a] font-bold text-xl">E</span><strong>EduTrack Academy</strong></div>
        <div><p class="text-[#d4a47e] text-sm uppercase tracking-[.2em] mb-5">Ruang belajar bersama</p><h1 class="text-5xl leading-tight font-semibold max-w-lg">Setiap langkah belajar, lebih berarti.</h1><p class="text-white/70 mt-6 max-w-md leading-relaxed">Pantau kelas, kehadiran, dan perkembangan siswa dalam satu ruang yang terhubung.</p></div>
        <p class="text-white/50 text-sm">EduTrack Academy · Sistem akademik</p>
    </section>
    <section class="flex items-center justify-center p-6"><div class="w-full max-w-md">
        <div class="mb-8"><p class="text-[#986044] text-sm font-semibold tracking-wide">EDUTRACK ACADEMY</p><h2 class="text-3xl font-semibold text-[#253b3a] mt-3">Selamat datang kembali</h2><p class="text-[#687872] mt-2">Masuk untuk melanjutkan kegiatan belajar.</p></div>
        <form method="POST" action="{{ route('login') }}" class="bg-white rounded-2xl border border-[#e8e0d8] shadow-[0_4px_0_#eae2d9,0_20px_50px_rgba(37,59,58,0.06)] p-7 space-y-5">@csrf
            <div><x-input-label for="email" value="Email"/><x-text-input id="email" class="block mt-2 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"/><x-input-error :messages="$errors->get('email')" class="mt-2"/></div>
            <div><x-input-label for="password" value="Password"/><x-text-input id="password" class="block mt-2 w-full" type="password" name="password" required autocomplete="current-password"/><x-input-error :messages="$errors->get('password')" class="mt-2"/></div>
            <label class="inline-flex items-center text-sm text-gray-600"><input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-primary-700 focus:ring-primary-500"><span class="ms-2">Ingat saya</span></label>
            <button class="w-full rounded-lg bg-[#253b3a] px-4 py-3 text-white font-semibold shadow-[0_3px_0_#152726] hover:bg-[#35514f] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#986044]">Masuk</button>
            <div class="flex flex-wrap gap-4 justify-between text-sm">@if (Route::has('password.request'))<a href="{{ route('password.request') }}" class="text-primary-700 underline">Lupa password?</a>@endif <span>Daftar: <a href="{{ route('register') }}" class="text-primary-700 underline">Siswa</a> · <a href="{{ route('register.guru') }}" class="text-primary-700 underline">Tentor</a> · <a href="{{ route('register.orang-tua') }}" class="text-primary-700 underline">Orang tua</a></span></div>
        </form>
    </div></section>
</div>
</x-guest-layout>
