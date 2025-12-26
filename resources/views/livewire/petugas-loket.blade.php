<div class="min-h-screen bg-blue-100 dark:bg-[#161615]">
    <!-- Navigation Bar -->
    <nav class="bg-white dark:bg-[#232323] shadow-lg border-b border-blue-100 dark:border-blue-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-3">
                    <span class="text-lg font-bold text-blue-900 dark:text-white">Rumah Sakit Sehat Selalu</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition-colors">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Flash Messages -->
            @if (session()->has('error'))
                <div class="mb-6 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl p-4" role="alert">
                    <p class="text-red-700 dark:text-red-300">{{ session('error') }}</p>
                </div>
            @endif

            @if (session()->has('success'))
                <div class="mb-6 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 rounded-xl p-4" role="alert">
                    <p class="text-emerald-700 dark:text-emerald-300">{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Loket Selection -->
                <div class="bg-white dark:bg-[#232323] rounded-xl shadow-xl border border-blue-100 dark:border-blue-900 p-6">
                    <h2 class="text-xl font-bold mb-6 text-gray-900 dark:text-white">Petugas Loket - Pilih Gigi</h2>
                    <div class="space-y-3">
                        @foreach($lokets as $loket)
                            <button wire:click="selectLoket({{ $loket->id }})"
                                wire:loading.attr="disabled"
                                wire:target="selectLoket({{ $loket->id }})"
                                class="w-full px-4 py-3 text-left rounded-lg text-sm font-medium transition-colors relative
                                {{ $selectedLoketId == $loket->id 
                                    ? 'bg-blue-500 text-white shadow-lg' 
                                    : 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 hover:bg-blue-100' }}
                                disabled:opacity-75 disabled:cursor-not-allowed">
                                <span class="flex justify-between items-center">
                                    <span>{{ $loket->nama_loket }}</span>
                                    <span wire:loading wire:target="selectLoket({{ $loket->id }})" class="inline-block">
                                        <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Waiting List -->
                <div class="bg-white dark:bg-[#232323] rounded-xl shadow-xl border border-blue-100 dark:border-blue-900 p-6">
                    <h2 class="text-xl font-bold mb-6 text-gray-900 dark:text-white">Daftar Antrian Menunggu</h2>
                    @if(empty($selectedLoketId))
                        <div class="text-center py-12">
                            <p class="text-gray-500 dark:text-gray-400">Pilih loket terlebih dahulu</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @forelse($waiting as $w)
                                <div class="flex items-center justify-between p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                                    <div>
                                        <span class="text-2xl font-bold text-blue-700 dark:text-blue-300">{{ $w->nomor_antrian }}</span>
                                    </div>
                                    <button wire:click="panggil({{ $w->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="panggil({{ $w->id }})"
                                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors shadow-lg disabled:opacity-75 disabled:cursor-not-allowed flex items-center">
                                        <span wire:loading.remove wire:target="panggil({{ $w->id }})">
                                            Panggil
                                        </span>
                                        <span wire:loading wire:target="panggil({{ $w->id }})" class="flex items-center">
                                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Memanggil...
                                        </span>
                                    </button>
                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <p class="text-gray-500 dark:text-gray-400">Tidak ada antrian menunggu</p>
                                </div>
                            @endforelse
                        </div>
                    @endif
                </div>

                <!-- Current Call -->
                <div class="bg-white dark:bg-[#232323] rounded-xl shadow-xl border border-blue-100 dark:border-blue-900 p-6">
                    <h2 class="text-xl font-bold mb-6 text-gray-900 dark:text-white">Sedang Dipanggil</h2>
                    @if($called)
                        <div class="text-center py-8 bg-blue-50 dark:bg-blue-900/20 rounded-xl border-2 border-blue-200 dark:border-blue-800">
                            <p class="text-6xl font-bold text-blue-600 dark:text-blue-400 mb-6">{{ $called->nomor_antrian }}</p>
                            <div class="flex gap-3 justify-center">
                                <button wire:click="panggilUlang({{ $called->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="panggilUlang({{ $called->id }})"
                                    class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors shadow-lg disabled:opacity-75 disabled:cursor-not-allowed flex items-center justify-center">
                                    <span wire:loading.remove wire:target="panggilUlang({{ $called->id }})">
                                        🔊 Panggil Ulang
                                    </span>
                                    <span wire:loading wire:target="panggilUlang({{ $called->id }})" class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Memanggil...
                                    </span>
                                </button>
                                <button wire:click="selesai({{ $called->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="selesai({{ $called->id }})"
                                    class="px-6 py-3 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600 transition-colors shadow-lg disabled:opacity-75 disabled:cursor-not-allowed flex items-center justify-center">
                                    <span wire:loading.remove wire:target="selesai({{ $called->id }})">
                                        Selesai
                                    </span>
                                    <span wire:loading wire:target="selesai({{ $called->id }})" class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Memproses...
                                    </span>
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-gray-500 dark:text-gray-400">Tidak ada antrian yang sedang dipanggil</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
