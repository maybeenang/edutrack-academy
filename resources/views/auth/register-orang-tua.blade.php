<x-guest-layout>

    <form class="flex justify-center min-h-screen items-center flex-col gap-5 p-5"
          method="POST"
          action="{{ route('register') }}">
        @csrf

        <div class="bg-[#D9D9D9] p-10 rounded-xl min-w-full md:min-w-96 flex flex-col gap-3">

            <h1 class="font-bold text-center text-2xl mb-5">Register Orang Tua</h1>

            @if (session('error'))
                <div class="bg-red-500 text-white p-2 rounded-md">
                    {{ session('error') }}
                </div>
            @endif

            <x-text-input class="form-input border-none rounded-md w-full"
                          :value="old('name')"
                          name="name" />
            <x-input-error :messages="$errors->get('name')"
                           class="-mt-2" />

            <x-text-input class="form-input border-none rounded-md w-full"
                          :value="old('email')"
                          type="email"
                          name="email" />
            <x-input-error :messages="$errors->get('email')"
                           class="-mt-2" />

            <div class="flex flex-col -mb-2">
                <select id="kelasSsiswa">
                    <option value="">
                        Pilih Kelas Siswa
                    </option>

                    @foreach ($kelas as $key => $item)
                        <option value="{{ $key }}">
                            {{ $item }}
                        </option>
                    @endforeach
                </select>

                <select name="nama_siswa"
                        id="nama_siswa"
                        class="form-input border-none rounded-md w-full">
                    <option value="">Pilih Siswa</option>
                    <option value="-">Kelas belum dipilih</option>
                </select>
            </div>

            @push('scripts')
                <script>
                    $(document).ready(function() {
                        const fetchSiswa = () => {
                            const kelas = $('#kelasSsiswa').val();
                            const url = "{{ route('get-siswa-by-kelas', ':kelas') }}".replace(':kelas', kelas);

                            $.get(url, function(data) {
                                $('#nama_siswa').empty();

                                if (data.length === 0) {
                                    $('#nama_siswa').append('<option value="-">Tidak ada siswa</option>');

                                    return;
                                }

                                $('#nama_siswa').append('<option value="">Pilih Siswa</option>');


                                $.each(data, function(index, siswa) {
                                    $('#nama_siswa').append('<option value="' + siswa?.id + '">' +
                                        siswa?.name + '</option>');
                                });
                            });
                        }

                        $('#kelasSsiswa').select2({
                            placeholder: 'Pilih Kelas Siswa',
                        });

                        $('#nama_siswa').select2();

                        if ($('#kelasSsiswa').val() === '') {
                            $('#nama_siswa').empty();
                            $('#nama_siswa').append('<option value="-">Kelas belum dipilih</option>');
                        } else {
                            fetchSiswa();
                        }

                        $('#kelasSsiswa').on('change', function() {
                            fetchSiswa();
                        });
                    });
                </script>
            @endpush

            <x-input-error :messages="$errors->get('nama_siswa')"
                           class="-mt-2" />

            <x-text-input class="form-input border-none rounded-md w-full"
                          name="hubungan"
                          :value="old('hubungan')"
                          placeholder="Hubungan Dengan Siswa" />
            <x-input-error :messages="$errors->get('hubungan')"
                           class="-mt-2" />

            <x-text-input class="form-input border-none rounded-md w-full"
                          name="password"
                          id="password"
                          type="password" />
            <x-input-error :messages="$errors->get('password')"
                           class="-mt-2" />

            <x-text-input class="form-input border-none rounded-md w-full"
                          name="password_confirmation"
                          id="password-confirmation"
                          placeholder="Konfirmasi Password"
                          type="password" />
            <x-input-error :messages="$errors->get('password_confirmation')"
                           class="-mt-2" />

        </div>
        <div class="min-w-full md:min-w-96 flex">
            <button class="bg-primary-900 flex-1 p-2 rounded-md font-semibold text-white">Register</button>
        </div>

        {{-- Register Ornag Tua Button --}}
        <div class="flex justify-center gap-2">
            <a href="{{ route('register') }}"
               class="text-primary-900 underline">Register Siswa</a>
            <a href="{{ route('register.guru') }}"
               class="text-primary-900 underline">Register Tentor</a>
        </div>
    </form>

</x-guest-layout>
