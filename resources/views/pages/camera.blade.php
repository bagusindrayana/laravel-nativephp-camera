<x-layouts::app :title="__('Camera Features')">
    <div class="flex h-full w-full flex-1 flex-col gap-4">
        <div class="grid auto-rows-min gap-4 md:grid-cols-1">
            <div class="relative h-full flex-1 overflow-y-auto rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 sm:p-6 bg-white dark:bg-zinc-900">
                <a href="{{ route('home') }}" class="inline-block mb-4 text-blue-600 dark:text-blue-400 hover:underline text-sm">← Back to Home</a>
                
                <div class="mb-4 sm:mb-6">
                    <h1 class="text-2xl sm:text-3xl font-bold mb-2">Camera Features</h1>
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">Explore different camera capabilities for your mobile application</p>
                </div>

                <div class="grid gap-4 sm:gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <!-- Photo Card -->
                    <a href="{{ route('camera.photo') }}" class="group block p-4 sm:p-6 border-2 border-neutral-200 dark:border-neutral-700 rounded-xl hover:border-blue-500 dark:hover:border-blue-500 transition-all hover:shadow-lg bg-gradient-to-br from-blue-50 to-white dark:from-zinc-800 dark:to-zinc-900">
                        <div class="flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 mb-3 sm:mb-4 rounded-full bg-blue-100 dark:bg-blue-900/30 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg sm:text-xl font-semibold mb-2 group-hover:text-blue-600 dark:group-hover:text-blue-400">Take Photo</h3>
                        <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400">Capture high-quality photos using device camera</p>
                    </a>

                    <!-- Video Card -->
                    <a href="{{ route('camera.video') }}" class="group block p-4 sm:p-6 border-2 border-neutral-200 dark:border-neutral-700 rounded-xl hover:border-purple-500 dark:hover:border-purple-500 transition-all hover:shadow-lg bg-gradient-to-br from-purple-50 to-white dark:from-zinc-800 dark:to-zinc-900">
                        <div class="flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 mb-3 sm:mb-4 rounded-full bg-purple-100 dark:bg-purple-900/30 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg sm:text-xl font-semibold mb-2 group-hover:text-purple-600 dark:group-hover:text-purple-400">Record Video</h3>
                        <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400">Record videos with customizable duration settings</p>
                    </a>

                    <!-- Gallery Card -->
                    <a href="{{ route('camera.gallery') }}" class="group block p-4 sm:p-6 border-2 border-neutral-200 dark:border-neutral-700 rounded-xl hover:border-green-500 dark:hover:border-green-500 transition-all hover:shadow-lg bg-gradient-to-br from-green-50 to-white dark:from-zinc-800 dark:to-zinc-900">
                        <div class="flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 mb-3 sm:mb-4 rounded-full bg-green-100 dark:bg-green-900/30 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg sm:text-xl font-semibold mb-2 group-hover:text-green-600 dark:group-hover:text-green-400">Gallery Picker</h3>
                        <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400">Select single or multiple images from gallery</p>
                    </a>
                </div>

                <div class="mt-6 sm:mt-8 p-3 sm:p-4 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
                    <h3 class="text-sm sm:text-base font-semibold mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        About Camera Features
                    </h3>
                    <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400">These features utilize NativePHP's Camera API to provide native camera functionality in your mobile application. Each feature demonstrates different capabilities of the camera system.</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
