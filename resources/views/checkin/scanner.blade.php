<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Scan QR Code Check-in untuk Event: ') }} {{ $event->nama_event }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-6">

                    {{-- Area untuk menampilkan video kamera --}}
                    <div id="qr-reader" class="w-full border bg-gray-100 rounded-lg overflow-hidden" style="max-width: 500px; margin: auto;"></div>
                    <div id="qr-reader-results" class="mt-4 text-center"></div>

                    {{-- Area untuk menampilkan hasil scan --}}
                    <div id="scan-result" class="mt-6 p-4 border rounded-lg text-center hidden">
                        <p id="result-message" class="font-semibold"></p>
                        <div id="result-detail" class="text-sm text-gray-600 mt-2"></div>
                    </div>

                     {{-- Tombol kembali --}}
                     <div class="text-center mt-6">
                         <a href="{{ route('events.show', $event) }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 transition">
                             Kembali ke Detail Event
                         </a>
                     </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Script untuk html5-qrcode --}}
    {{-- Ambil versi terbaru dari CDN --}}
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const resultContainer = document.getElementById('scan-result');
            const resultMessage = document.getElementById('result-message');
            const resultDetail = document.getElementById('result-detail');
            let lastScanTime = 0; // Untuk mencegah scan berulang terlalu cepat
            const scanCooldown = 3000; // Cooldown 3 detik

            function onScanSuccess(decodedText, decodedResult) {
                // Handle on success condition with the decoded text or result.
                console.log(`Scan result: ${decodedText}`, decodedResult);

                const now = Date.now();
                if (now - lastScanTime < scanCooldown) {
                    console.log("Scan cooldown active, ignoring result.");
                    return; // Abaikan jika masih dalam cooldown
                }
                lastScanTime = now;

                // Tampilkan loading atau status processing
                resultMessage.textContent = 'Memproses QR Code...';
                resultDetail.textContent = '';
                resultContainer.className = 'mt-6 p-4 border rounded-lg text-center bg-yellow-100 border-yellow-300'; // Styling loading
                resultContainer.classList.remove('hidden');

                // Kirim data ke backend
                processQrCode(decodedText);
            }

            async function processQrCode(qrCodeData) {
                try {
                    const response = await fetch('{{ route("checkin.process") }}', { // Panggil route backend
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}', // Kirim CSRF token
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            qr_code: qrCodeData,
                            event_id: {{ $event->id }} // Kirim ID event saat ini
                        })
                    });

                    const data = await response.json();

                    // Tampilkan hasil dari backend
                    resultMessage.textContent = data.message;
                    if (data.detail) {
                        resultDetail.innerHTML = `Nama: ${data.detail.nama || 'N/A'}<br>Jenis: ${data.detail.jenis || 'N/A'}<br>Waktu: ${data.detail.waktu || 'N/A'}`;
                    } else {
                         resultDetail.textContent = '';
                    }


                    if (data.success) {
                         resultContainer.className = 'mt-6 p-4 border rounded-lg text-center bg-green-100 border-green-300 text-green-800'; // Styling sukses
                    } else {
                         // Tentukan styling error berdasarkan status code jika ada (misal: 409 Conflict untuk sudah check-in)
                         if (response.status === 409) {
                             resultContainer.className = 'mt-6 p-4 border rounded-lg text-center bg-orange-100 border-orange-300 text-orange-800'; // Styling sudah dipakai
                         } else {
                             resultContainer.className = 'mt-6 p-4 border rounded-lg text-center bg-red-100 border-red-300 text-red-800'; // Styling error umum
                         }
                    }

                } catch (error) {
                    console.error('Error processing QR code:', error);
                    resultMessage.textContent = 'Terjadi kesalahan saat menghubungi server.';
                    resultDetail.textContent = '';
                    resultContainer.className = 'mt-6 p-4 border rounded-lg text-center bg-red-100 border-red-300 text-red-800'; // Styling error
                } finally {
                     resultContainer.classList.remove('hidden');
                     // Set timeout untuk reset tampilan setelah beberapa detik,
                     // agar bisa scan lagi tanpa refresh
                     setTimeout(() => {
                         // Reset hanya jika tidak ada scan baru dalam interval
                         if (Date.now() - lastScanTime >= scanCooldown - 500) { // Toleransi 0.5 detik
                             resultContainer.classList.add('hidden');
                             resultMessage.textContent = '';
                             resultDetail.textContent = '';
                         }
                     }, scanCooldown + 2000); // Tampilkan hasil selama 5 detik
                }
            }

            // Inisialisasi scanner
            var html5QrcodeScanner = new Html5QrcodeScanner(
                "qr-reader", { fps: 10, qrbox: 250 }); // fps: frame per second, qrbox: ukuran area scan

            html5QrcodeScanner.render(onScanSuccess);

        });
    </script>
</x-app-layout>
