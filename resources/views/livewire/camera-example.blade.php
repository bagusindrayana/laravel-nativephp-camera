<div class="flex flex-col gap-4">
    <h2 class="mb-4 font-semibold">Mobile Camera Examples (NativePHP)</h2>

    @if ($message)
        <div class="mb-4 p-3 bg-zinc-200 dark:bg-zinc-700 rounded">{{ $message }}</div>
    @endif

    <div class="grid gap-4 md:grid-cols-2">
        <div class="p-4 border border-neutral-200 dark:border-neutral-700 rounded-lg bg-white dark:bg-zinc-800">
            <button wire:click="takePhoto()" class="inline-block px-5 py-1.5 bg-zinc-900 text-white rounded-sm">Take Photo</button>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-2">Calls <code>Camera::getPhoto()</code> on the server; native client opens camera.</p>
        </div>

        <div class="p-4 border border-neutral-200 dark:border-neutral-700 rounded-lg bg-white dark:bg-zinc-800">
            <div class="flex items-center gap-2">
                <input wire:model.lazy="duration" type="number" min="1" placeholder="Max duration (s)" class="px-2 py-1 border rounded w-36 bg-white dark:bg-zinc-700 text-black dark:text-white" />
                <button type="button" wire:click="recordVideo($event.target.previousElementSibling.value)" class="inline-block px-5 py-1.5 bg-zinc-900 text-white rounded-sm">Record Video</button>
            </div>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-2">Calls <code>Camera::recordVideo()</code>. Provide optional max duration.</p>
        </div>

        <div class="p-4 border border-neutral-200 dark:border-neutral-700 rounded-lg bg-white dark:bg-zinc-800">
            <div class="flex gap-2">
                <button wire:click="pickImages(false)" class="inline-block px-5 py-1.5 bg-zinc-700 text-white border rounded-sm">Pick Single Image</button>
                <button wire:click="pickImages(true)" class="inline-block px-5 py-1.5 bg-zinc-700 text-white border rounded-sm">Pick Multiple Images</button>
            </div>
            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-2">Calls <code>Camera::pickImages()</code> to open gallery picker.</p>
        </div>
    </div>
</div>
