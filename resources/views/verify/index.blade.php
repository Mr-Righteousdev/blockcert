@extends('verify.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
    <div class="p-6">
        <div class="text-center mb-6">
            <svg class="w-16 h-16 mx-auto text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mt-4">Verify Certificate</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Scan QR code or enter certificate hash</p>
        </div>

        <div class="space-y-4">
            <button onclick="startCamera()"
                    class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.76-.9l.457-1.05A2 2 0 0111.07 3h5.86a2 2 0 011.76.9l.457 1.05a2 2 0 001.76.9H17a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Scan QR Code
            </button>

            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white dark:bg-gray-800 text-gray-500">or enter hash manually</span>
                </div>
            </div>

            <form action="{{ route('verify') }}" method="GET" class="space-y-3">
                <div>
                    <input type="text" name="hash" id="hash"
                           class="w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Paste certificate hash here..." />
                </div>
                <button type="submit"
                        class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
                    Verify Certificate
                </button>
            </form>
        </div>

        <div id="reader" class="hidden mt-4 rounded-lg overflow-hidden bg-black"></div>
    </div>
</div>

<script>
let html5QrcodeScanner = null;

function startCamera() {
    const reader = document.getElementById('reader');
    reader.classList.remove('hidden');

    if (html5QrcodeScanner) {
        return;
    }

    html5QrcodeScanner = new Html5Qrcode("reader");

    html5QrcodeScanner.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: { width: 250, height: 250 }
        },
        (decodedText) => {
            html5QrcodeScanner.stop();
            reader.classList.add('hidden');
            window.location.href = '{{ route("verify") }}/' + decodedText;
        },
        (errorMessage) => {
            // Ignore scan errors
        }
    ).catch((err) => {
        console.error('Camera error:', err);
        reader.classList.add('hidden');
        alert('Could not start camera. Please enter hash manually.');
    });
}

function stopCamera() {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.stop().then(() => {
            html5QrcodeScanner = null;
        }).catch(() => {});
    }
}
</script>
@endsection