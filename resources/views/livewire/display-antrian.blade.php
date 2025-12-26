<div class="min-h-screen bg-blue-100 dark:bg-[#161615] py-8 px-4">
    <!-- Header Section -->
    <div class="max-w-7xl mx-auto mb-8">
        <div class="bg-blue-500 rounded-xl p-6 shadow-lg">
            <div class="flex items-center justify-center mb-4">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white text-center">Display Antrian</h1>
            <p class="text-blue-100 text-center mt-2">Rumah Sakit Sehat Selalu</p>
        </div>
    </div>

    <div wire:poll.3000ms="loadCalled" 
         id="display-container"
         class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Antrian yang Sedang Dipanggil -->
        <div class="bg-white dark:bg-[#232323] rounded-xl shadow-xl overflow-hidden border border-blue-100">
            <div class="bg-blue-500 p-4">
                <h3 class="text-xl font-bold text-white text-center flex items-center justify-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                    Sedang Dipanggil
                </h3>
            </div>
            <div class="p-6">
                @if($called->isEmpty())
                    <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                        <p>Tidak ada antrian yang sedang dipanggil.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($called as $a)
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-6 border border-blue-100 dark:border-blue-800"
                                data-antrian-id="{{ $a->id }}"
                                data-nomor-antrian="{{ $a->nomor_antrian }}"
                                data-nama-loket="{{ $a->loket->nama_loket }}"
                                data-waktu-panggil="{{ $a->waktu_panggil ? $a->waktu_panggil->getTimestamp() : '' }}">
                                <div class="text-center">
                                    <h4 class="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-3">{{ $a->nomor_antrian }}</h4>
                                    <p class="text-lg text-gray-600 dark:text-gray-300">{{ $a->loket->nama_loket }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Antrian Berikutnya -->
        <div class="bg-white dark:bg-[#232323] rounded-xl shadow-xl overflow-hidden border border-blue-100">
            <div class="bg-emerald-500 p-4">
                <h3 class="text-xl font-bold text-white text-center flex items-center justify-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Antrian Berikutnya
                </h3>
            </div>
            <div class="p-6">
                @if($next->isEmpty())
                    <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        <p>Tidak ada antrian berikutnya.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($next as $n)
                            <div class="bg-emerald-50 dark:bg-emerald-900/20 rounded-lg p-6 border border-emerald-100 dark:border-emerald-800">
                                <div class="text-center">
                                    <h4 class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mb-3">{{ $n->nomor_antrian }}</h4>
                                    <p class="text-lg text-gray-600 dark:text-gray-300">{{ $n->loket->nama_loket }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';
    
    // Track announced antrian: store antrianId -> waktuPanggil timestamp
    let announcedAntrianTimes = new Map();
    
    // Load from sessionStorage if available
    try {
        const stored = sessionStorage.getItem('announcedAntrianTimes');
        if (stored) {
            const storedData = JSON.parse(stored);
            announcedAntrianTimes = new Map(storedData);
        }
    } catch(e) {
        console.warn('Could not load announced antrian times from storage');
    }
    
    // Function to save announced times to sessionStorage
    function saveAnnouncedTimes() {
        try {
            sessionStorage.setItem('announcedAntrianTimes', JSON.stringify(Array.from(announcedAntrianTimes.entries())));
        } catch(e) {
            console.warn('Could not save announced antrian times to storage');
        }
    }
    
    // Function to speak text
    function speak(text) {
        if ('speechSynthesis' in window) {
            // Cancel any ongoing speech
            window.speechSynthesis.cancel();
            
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'id-ID'; // Indonesian language
            utterance.rate = 0.9; // Slightly slower for clarity
            utterance.pitch = 1;
            utterance.volume = 1;
            
            window.speechSynthesis.speak(utterance);
        }
    }
    
    // Function to check for new antrian and announce
    function checkForNewAntrian() {
        const antrianItems = document.querySelectorAll('[data-antrian-id]');
        
        antrianItems.forEach(item => {
            const antrianId = String(item.getAttribute('data-antrian-id'));
            const waktuPanggil = item.getAttribute('data-waktu-panggil');
            
            if (!waktuPanggil) return; // Skip if no waktu_panggil
            
            const waktuPanggilNum = parseInt(waktuPanggil);
            const lastAnnouncedTime = announcedAntrianTimes.get(antrianId);
            
            // If new antrian or waktu_panggil has changed (newer), announce it
            if (!lastAnnouncedTime || waktuPanggilNum > lastAnnouncedTime) {
                // Update the tracking
                announcedAntrianTimes.set(antrianId, waktuPanggilNum);
                saveAnnouncedTimes();
                
                const nomorAntrian = item.getAttribute('data-nomor-antrian');
                const namaLoket = item.getAttribute('data-nama-loket');
                
                const announcementText = `Antrian ${nomorAntrian} Harap ke loket ${namaLoket}`;
                speak(announcementText);
            }
        });
    }
    
    // Listen for Livewire updates
    document.addEventListener('livewire:init', () => {
        Livewire.hook('morph.updated', ({ el, component }) => {
            // Check if the update happened in our display container
            const displayContainer = document.getElementById('display-container');
            if (displayContainer && displayContainer.contains(el)) {
                // Small delay to ensure DOM is fully updated
                setTimeout(checkForNewAntrian, 200);
            }
        });
    });
    
    // Listen for Livewire polling updates
    document.addEventListener('livewire:poll', () => {
        setTimeout(checkForNewAntrian, 200);
    });
    
    // Also check on initial page load
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(checkForNewAntrian, 500);
    });
    
    // Check periodically (backup in case Livewire events don't fire)
    setInterval(checkForNewAntrian, 3000);
})();
</script>
