<div class="space-y-4">
    @if ($message)
        <div class="p-4 rounded-lg {{ str_contains($message, 'Error') ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300' : 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300' }}">
            <p class="text-sm font-medium">{{ $message }}</p>
        </div>
    @endif

    <div class="flex flex-col items-center justify-center p-8 border-2 border-dashed border-zinc-300 dark:border-zinc-600 rounded-lg">
        <svg class="w-20 h-20 text-zinc-400 dark:text-zinc-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        
        <button 
            wire:click="takePhoto" 
            class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
            </svg>
            Capture Photo
        </button>
        
        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-3">Click to open camera</p>
    </div>

    @if ($photoPath)
        <div class="p-4 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
            <h4 class="font-semibold mb-2">Last Captured Photo:</h4>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 break-all">{{ $photoPath }}</p>
        </div>
    @endif
</div>
