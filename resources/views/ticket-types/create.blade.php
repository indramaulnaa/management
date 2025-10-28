<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{-- Menggunakan $event->nama_event agar konsisten --}}
            {{ __('Tambah Tipe Tiket untuk Event: ') }} {{ $event->nama_event }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('events.ticket-types.store', $event) }}">
                        @csrf

                        <!-- PERBAIKAN: Atribut 'for', 'id', 'name', 'old()', dan 'get()' disesuaikan -->
                        <div>
                            <x-input-label for="nama_tiket" :value="__('Nama Tiket (cth: VIP, Reguler)')" />
                            <x-text-input id="nama_tiket" class="block mt-1 w-full" type="text" name="nama_tiket" :value="old('nama_tiket')" required autofocus />
                            <x-input-error :messages="$errors->get('nama_tiket')" class="mt-2" />
                        </div>

                        <!-- PERBAIKAN: Atribut 'for', 'id', 'name', 'old()', dan 'get()' disesuaikan -->
                        <div class="mt-4">
                            <x-input-label for="harga" :value="__('Harga (isi 0 jika gratis)')" />
                            <x-text-input id="harga" class="block mt-1 w-full" type="number" name="harga" :value="old('harga')" required />
                            <x-input-error :messages="$errors->get('harga')" class="mt-2" />
                        </div>

                        <!-- 'kuota' sudah benar, tidak perlu diubah -->
                        <div class="mt-4">
                            <x-input-label for="kuota" :value="__('Kuota (Jumlah Tiket Tersedia)')" />
                            <x-text-input id="kuota" class="block mt-1 w-full" type="number" name="kuota" :value="old('kuota')" required />
                            <x-input-error :messages="$errors->get('kuota')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-4">
                                {{ __('Simpan') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

