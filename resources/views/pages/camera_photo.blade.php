<x-layouts::app :title="__('Take Photo')">
    <div class="flex h-full w-full flex-1 flex-col gap-4">
        <div class="relative h-full flex-1 overflow-y-auto rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 sm:p-6 bg-white dark:bg-zinc-900">
            <a href="{{ route('camera.index') }}" class="inline-block mb-4 text-blue-600 dark:text-blue-400 hover:underline text-sm">← Back to Camera Features</a>
            
            <div class="mb-4 sm:mb-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-blue-100 dark:bg-blue-900/30 flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-2xl sm:text-3xl font-bold truncate">Take Photo</h1>
                        <p class="text-sm text-zinc-600 dark:text-zinc-400">Capture photos using your device camera</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 sm:gap-6 lg:grid-cols-2">
                <!-- Camera Action -->
                <div class="p-4 sm:p-6 border-2 border-blue-200 dark:border-blue-800 rounded-xl bg-gradient-to-br from-blue-50 to-white dark:from-zinc-800 dark:to-zinc-900">
                    <h3 class="text-base sm:text-lg font-semibold mb-4">Camera Control</h3>
                    @livewire('camera-photo')
                </div>

                <!-- Information Panel -->
                <div class="space-y-3 sm:space-y-4">
                    <div class="p-3 sm:p-4 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
                        <h4 class="text-sm sm:text-base font-semibold mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Features
                        </h4>
                        <ul class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 space-y-1 ml-6 sm:ml-7">
                            <li>• High-quality photo capture</li>
                            <li>• Native camera interface</li>
                            <li>• Instant preview</li>
                            <li>• Auto-save to device</li>
                        </ul>
                    </div>

                    <div class="p-3 sm:p-4 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
                        <h4 class="text-sm sm:text-base font-semibold mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-amber-600 dark:text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            </svg>
                            Technical Details
                        </h4>
                        <div class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 space-y-2">
                            <p><code class="px-2 py-1 bg-zinc-200 dark:bg-zinc-700 rounded text-xs break-all">Camera::getPhoto()</code></p>
                            <p class="text-xs">This method opens the native camera interface and returns the captured photo data to your application.</p>
                        </div>
                    </div>

                    <div class="p-3 sm:p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                        <h4 class="text-sm sm:text-base font-semibold mb-2 flex items-center gap-2 text-blue-700 dark:text-blue-300">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Tip
                        </h4>
                        <p class="text-xs sm:text-sm text-blue-700 dark:text-blue-300">Make sure your device has camera permissions enabled for the best experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
