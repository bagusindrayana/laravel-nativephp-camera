<div class="space-y-4">
    <!-- Device & Battery Info Row -->
    <div class="grid auto-rows-min gap-4 md:grid-cols-2 lg:grid-cols-4">
        <!-- Device Info -->
        <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Device</h3>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">{{ $deviceInfo['name'] ?? 'N/A' }}</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $deviceInfo['model'] ?? 'N/A' }}</p>
                    @if(isset($deviceInfo['isVirtual']) && $deviceInfo['isVirtual'])
                        <span class="inline-block mt-2 px-2 py-1 text-xs bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 rounded">Emulator</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Battery Info -->
        <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        @if($batteryInfo['isCharging'])
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        @else
                            <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                            </svg>
                        @endif
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Battery</h3>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                        {{ $batteryInfo['isCharging'] ? 'Charging' : 'Not Charging' }}
                    </p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $batteryInfo['level'] ?? 0 }}%</p>
                    <div class="mt-2 w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                        <div class="h-2 rounded-full {{ $batteryInfo['level'] > 50 ? 'bg-green-500' : ($batteryInfo['level'] > 20 ? 'bg-yellow-500' : 'bg-red-500') }}" style="width: {{ $batteryInfo['level'] ?? 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CPU Info -->
        <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">CPU</h3>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1 truncate">{{ $systemInfo['cpu']['model'] ?? 'N/A' }}</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $systemInfo['cpu']['cores'] ?? 'N/A' }} Cores</p>
                </div>
            </div>
        </div>

        <!-- Memory Info -->
        <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Memory</h3>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Used: {{ $systemInfo['memory']['used'] ?? 'N/A' }}</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $systemInfo['memory']['total'] ?? 'N/A' }}</p>
                    <div class="mt-2 w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                        @php
                            $memoryUsedPercent = 0;
                            if (isset($systemInfo['memory']['total']) && isset($systemInfo['memory']['used'])) {
                                $total = (float) filter_var($systemInfo['memory']['total'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                                $used = (float) filter_var($systemInfo['memory']['used'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                                if ($total > 0) {
                                    $memoryUsedPercent = ($used / $total) * 100;
                                }
                            }
                        @endphp
                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $memoryUsedPercent }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Device Details & System Info -->
    <div class="grid gap-4 lg:grid-cols-2">
        <!-- Device Details -->
        <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Device Information</h3>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Platform</p>
                    <p class="text-base font-medium text-gray-900 dark:text-white capitalize">{{ $deviceInfo['platform'] ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Manufacturer</p>
                    <p class="text-base font-medium text-gray-900 dark:text-white">{{ $deviceInfo['manufacturer'] ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">OS Version</p>
                    <p class="text-base font-medium text-gray-900 dark:text-white">{{ $deviceInfo['osVersion'] ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">WebView</p>
                    <p class="text-base font-medium text-gray-900 dark:text-white">{{ $deviceInfo['webViewVersion'] ?? 'N/A' }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Device ID</p>
                    <p class="text-xs font-mono text-gray-900 dark:text-white break-all">{{ $deviceInfo['id'] ?? 'N/A' }}</p>
                </div>
                @if(isset($deviceInfo['memUsed']) && $deviceInfo['memUsed'] !== 'N/A')
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">App Memory Used</p>
                    <p class="text-base font-medium text-gray-900 dark:text-white">{{ $deviceInfo['memUsed'] }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- System Information -->
        <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">System Information</h3>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Operating System</p>
                    <p class="text-base font-medium text-gray-900 dark:text-white">{{ $systemInfo['os']['name'] ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Architecture</p>
                    <p class="text-base font-medium text-gray-900 dark:text-white">{{ $systemInfo['os']['architecture'] ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">PHP Version</p>
                    <p class="text-base font-medium text-gray-900 dark:text-white">{{ $systemInfo['php']['version'] ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">PHP Memory Limit</p>
                    <p class="text-base font-medium text-gray-900 dark:text-white">{{ $systemInfo['php']['memory_limit'] ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Disk Total</p>
                    <p class="text-base font-medium text-gray-900 dark:text-white">{{ $systemInfo['disk']['total'] ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Disk Free</p>
                    <p class="text-base font-medium text-gray-900 dark:text-white">{{ $systemInfo['disk']['free'] ?? 'N/A' }}</p>
                </div>
            </div>
            
            <div class="mt-4">
                <button wire:click="refresh" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors text-sm">
                    Refresh All Info
                </button>
            </div>
        </div>
    </div>
</div>
