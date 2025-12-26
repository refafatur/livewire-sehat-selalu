


<div class="min-h-screen flex items-center justify-center bg-blue-100 dark:bg-[#161615] py-4 sm:py-6">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-[#161615] rounded-xl shadow-lg overflow-hidden border border-blue-100">
            <!-- Hero Section -->
            <div class="bg-blue-500 p-4 sm:p-6 flex flex-col items-center justify-center">
                <div class="mb-2">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zm0 13v7m0-7l-7-3m7 3l7-3"/></svg>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-white text-center">Rumah Sakit Sehat Selalu</h1>
                <p class="text-blue-100 mt-2 text-center text-sm sm:text-base">Silakan pilih loket pendaftaran untuk mengambil nomor antrian.</p>
            </div>

            <!-- Content -->
            <div class="p-4 sm:p-6">
                <!-- Flash Message -->
                @if (session('message'))
                    <div class="bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-6 flex flex-col items-center" role="alert">
                        <span class="block sm:inline text-center">{{ session('message') }}</span>
                        @if($lastAntrian)
                            <button
                                onclick="window.open('{{ route('print.ticket', ['antrianId' => $lastAntrian->id]) }}', 'Cetak Tiket', 'width=400,height=600')"
                                class="mt-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded shadow"
                            >
                                Cetak Nomor Antrian
                            </button>
                        @endif
                    </div>
                @endif

                <h2 class="text-lg sm:text-xl font-semibold text-blue-700 dark:text-white mb-4 text-center">Pilih Loket Pendaftaran</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($lokets as $loket)
                        <div class="border border-blue-100 rounded-xl p-4 bg-white dark:bg-[#232323] shadow-xl hover:shadow-2xl hover:scale-[1.03] transition-all duration-200 flex flex-col justify-between items-center">
                            <div class="flex-1 flex flex-col items-center justify-center w-full">
                                <div class="mb-3">
                                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                                </div>
                                <h3 class="font-bold text-lg mb-2 text-blue-700 dark:text-blue-300 text-center">{{ $loket->nama }}</h3>
                                <p class="text-gray-700 dark:text-gray-300 text-sm mb-3 text-center">{{ $loket->deskripsi }}</p>
                                <span class="inline-block mb-3 px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700 font-semibold">Loket #{{ $loket->id }}</span>
                            </div>
                            <button
                                wire:click="daftar({{ $loket->id }})"
                                wire:loading.attr="disabled"
                                wire:target="daftar({{ $loket->id }})"
                                class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-2 sm:px-4 rounded shadow-xl transition text-base sm:text-lg mt-2 disabled:opacity-75 disabled:cursor-not-allowed"
                            >
                                <span wire:loading.remove wire:target="daftar({{ $loket->id }})">
                                    Ambil Nomor Antrian
                                </span>
                                <span wire:loading wire:target="daftar({{ $loket->id }})" class="flex items-center justify-center">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Memproses...
                                </span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>