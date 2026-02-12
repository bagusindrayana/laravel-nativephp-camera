<div class="space-y-4">
    @if ($message)
        <div class="p-4 rounded-lg {{ str_contains($message, 'Error') ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300' : 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300' }}">
            <p class="text-sm font-medium">{{ $message }}</p>
        </div>
    @endif

    <div class="flex flex-col items-center justify-center p-8 border-2 border-dashed border-zinc-300 dark:border-zinc-600 rounded-lg">
        <svg class="w-20 h-20 text-zinc-400 dark:text-zinc-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
        </svg>
        
        <div class="flex flex-col items-center gap-3 w-full max-w-xs">
            <div class="w-full">
                <label class="block text-sm font-medium mb-2 text-zinc-700 dark:text-zinc-300">Maximum Duration (seconds)</label>
                <input 
                    wire:model="duration" 
                    type="number" 
                    min="1" 
                    placeholder="30" 
                    class="w-full px-4 py-2 border border-zinc-300 dark:border-zinc-600 rounded-lg bg-white dark:bg-zinc-700 text-black dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent" />
                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Leave empty for unlimited</p>
            </div>
            
            <button 
                wire:click="recordVideo" 
                class="w-full px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg shadow-md transition-colors flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="8"></circle>
                </svg>
                Start Recording
            </button>
        </div>
    </div>

    @if ($videoPath)
        <div class="p-4 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
            <h4 class="font-semibold mb-2">Last Recorded Video:</h4>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 break-all">{{ $videoPath }}</p>
        </div>
    @endif
</div>
