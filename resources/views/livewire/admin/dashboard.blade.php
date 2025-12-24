<div class="min-h-screen bg-neutral-primary-soft lg:ml-64 mt-14 p-6">
    <div class="bg-white border rounded-lg shadow-sm p-6">

        <h1 class="text-2xl font-semibold mb-6">Permintaan Akses Video</h1>

        @forelse($requests as $req)
        <div class="flex items-center justify-between border-b py-4">

            <div>
                <p class="font-semibold">
                    {{ $req->user->name }}
                </p>
                <p class="text-sm text-gray-500">
                    Meminta akses video:
                    <span class="font-medium">{{ $req->video->title }}</span>
                </p>
            </div>

            <div class="flex items-center gap-3">
                {{-- Input durasi --}}
                <input type="number" min="1" wire:model.defer="durations.{{ $req->id }}" class="w-24 px-3 py-2 border rounded text-sm" placeholder="Jam">

                {{-- Approve --}}
                <button wire:click="approve({{ $req->id }})" class="px-4 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                    Approve
                </button>
            </div>

        </div>
        @empty
        <p class="text-center text-gray-500">Tidak ada permintaan akses.</p>
        @endforelse

    </div>
</div>
