<x-layouts::app :title="__('Pick From Gallery')">
    <div class="flex h-full w-full flex-1 flex-col gap-4">
        <div class="relative h-full flex-1 overflow-y-auto rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 sm:p-6 bg-white dark:bg-zinc-900">
            <a href="{{ route('camera.index') }}" class="inline-block mb-4 text-green-600 dark:text-green-400 hover:underline text-sm">← Back to Camera Features</a>
            
            <div class="mb-4 sm:mb-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-green-100 dark:bg-green-900/30 flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-2xl sm:text-3xl font-bold truncate">Gallery Picker</h1>
                        <p class="text-sm text-zinc-600 dark:text-zinc-400">Select images from your device gallery</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 sm:gap-6 lg:grid-cols-2">
                <!-- Gallery Picker Control -->
                <div class="p-4 sm:p-6 border-2 border-green-200 dark:border-green-800 rounded-xl bg-gradient-to-br from-green-50 to-white dark:from-zinc-800 dark:to-zinc-900">
                    <h3 class="text-base sm:text-lg font-semibold mb-4">Image Selection</h3>
                    @livewire('camera-gallery')
                </div>

                <!-- Information Panel -->
                <div class="space-y-3 sm:space-y-4">
                    <div class="p-3 sm:p-4 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
                        <h4 class="text-sm sm:text-base font-semibold mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-green-600 dark:text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Selection Modes
                        </h4>
                        <ul class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 space-y-1 ml-6 sm:ml-7">
                            <li>• Single image selection</li>
                            <li>• Multiple images selection</li>
                            <li>• Browse all gallery albums</li>
                            <li>• Preview before selection</li>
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
                            <p><code class="px-2 py-1 bg-zinc-200 dark:bg-zinc-700 rounded text-xs break-all">Camera::pickImages($multiple)</code></p>
                            <p class="text-xs">Opens the native gallery picker. Pass <code class="px-1 bg-zinc-200 dark:bg-zinc-700 rounded text-xs">true</code> for multiple selection or <code class="px-1 bg-zinc-200 dark:bg-zinc-700 rounded text-xs">false</code> for single image.</p>
                        </div>
                    </div>

                    <div class="p-3 sm:p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                        <h4 class="text-sm sm:text-base font-semibold mb-2 flex items-center gap-2 text-green-700 dark:text-green-300">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Use Cases
                        </h4>
                        <ul class="text-xs sm:text-sm text-green-700 dark:text-green-300 space-y-1">
                            <li>• Profile picture upload</li>
                            <li>• Photo album creation</li>
                            <li>• Image sharing features</li>
                            <li>• Batch image processing</li>
                        </ul>
                    </div>

                    <div class="p-3 sm:p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                        <h4 class="text-sm sm:text-base font-semibold mb-2 flex items-center gap-2 text-blue-700 dark:text-blue-300">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Info
                        </h4>
                        <p class="text-xs sm:text-sm text-blue-700 dark:text-blue-300">Selected images are returned as file paths that can be processed or uploaded to your server.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
