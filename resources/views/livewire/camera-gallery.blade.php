<div class="space-y-4">
    @if ($message)
        <div class="p-4 rounded-lg {{ str_contains($message, 'Error') ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300' : 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' }}">
            <p class="text-sm font-medium">{{ $message }}</p>
        </div>
    @endif

    <div class="flex flex-col items-center justify-center p-8 border-2 border-dashed border-zinc-300 dark:border-zinc-600 rounded-lg">
        <svg class="w-20 h-20 text-zinc-400 dark:text-zinc-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        
        <div class="flex flex-col gap-3">
            <button 
                wire:click="pickImages(false)" 
                class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Pick Single Image
            </button>
            
            <button 
                wire:click="pickImages(true)" 
                class="px-6 py-3 bg-green-700 hover:bg-green-800 text-white font-semibold rounded-lg shadow-md transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                Pick Multiple Images
            </button>
        </div>
        
        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-3">Select images from your gallery</p>
    </div>

    @if (count($selectedImages) > 0)
        <div class="p-4 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
            <h4 class="font-semibold mb-3">Selected Images ({{ count($selectedImages) }}):</h4>
            <div class="space-y-2">
                @foreach ($selectedImages as $index => $image)
                    <div class="p-2 bg-white dark:bg-zinc-700 rounded text-sm">
                        <span class="font-medium text-green-600 dark:text-green-400">{{ $index + 1 }}.</span>
                        <span class="text-zinc-600 dark:text-zinc-400 break-all ml-2">{{ $image }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
