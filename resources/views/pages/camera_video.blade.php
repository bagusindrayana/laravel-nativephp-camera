<x-layouts::app :title="__('Record Video')">
    <div class="flex h-full w-full flex-1 flex-col gap-4">
        <div class="relative h-full flex-1 overflow-y-auto rounded-xl border border-neutral-200 dark:border-neutral-700 p-4 sm:p-6 bg-white dark:bg-zinc-900">
            <a href="{{ route('camera.index') }}" class="inline-block mb-4 text-purple-600 dark:text-purple-400 hover:underline text-sm">← Back to Camera Features</a>
            
            <div class="mb-4 sm:mb-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-purple-100 dark:bg-purple-900/30 flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-2xl sm:text-3xl font-bold truncate">Record Video</h1>
                        <p class="text-sm text-zinc-600 dark:text-zinc-400">Capture video with customizable duration</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 sm:gap-6 lg:grid-cols-2">
                <!-- Video Recording Control -->
                <div class="p-4 sm:p-6 border-2 border-purple-200 dark:border-purple-800 rounded-xl bg-gradient-to-br from-purple-50 to-white dark:from-zinc-800 dark:to-zinc-900">
                    <h3 class="text-base sm:text-lg font-semibold mb-4">Video Recording</h3>
                    @livewire('camera-video')
                </div>

                <!-- Information Panel -->
                <div class="space-y-3 sm:space-y-4">
                    <div class="p-3 sm:p-4 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
                        <h4 class="text-sm sm:text-base font-semibold mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-purple-600 dark:text-purple-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Recording Options
                        </h4>
                        <ul class="text-sm text-zinc-600 dark:text-zinc-400 space-y-1 ml-7">
                            <li>• Set maximum duration</li>
                            <li>• HD video quality</li>
                            <li>• Audio recording included</li>
                            <li>• Real-time preview</li>
                        </ul>
                    </div>

                    <div class="p-4 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
                        <h4 class="font-semibold mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            </svg>
                            Technical Details
                        </h4>
                        <div class="text-sm text-zinc-600 dark:text-zinc-400 space-y-2">
                            <p><code class="px-2 py-1 bg-zinc-200 dark:bg-zinc-700 rounded text-xs">Camera::recordVideo($duration)</code></p>
                            <p class="text-xs">Opens the native video recorder with optional maximum duration parameter (in seconds).</p>
                        </div>
                    </div>

                    <div class="p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg">
                        <h4 class="font-semibold mb-2 flex items-center gap-2 text-purple-700 dark:text-purple-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                            Pro Tip
                        </h4>
                        <p class="text-sm text-purple-700 dark:text-purple-300">Leave duration empty for unlimited recording, or set a specific time limit to control video length.</p>
                    </div>

                    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                        <h4 class="font-semibold mb-2 flex items-center gap-2 text-amber-700 dark:text-amber-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            Note
                        </h4>
                        <p class="text-sm text-amber-700 dark:text-amber-300">Video files may be large. Ensure sufficient storage space is available on your device.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
