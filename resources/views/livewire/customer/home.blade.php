<div class="min-h-screen bg-neutral-primary-soft max-w-7xl lg:mx-auto mt-14 p-4">
    <div class="p-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($videos as $video)
        <div class="bg-white max-w-sm rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition overflow-hidden">

            {{-- Video Area --}}
            <div class="relative p-4 ">
                <video class="w-96 h-48 object-cover rounded-base
            {{ auth()->user()->canAccessVideo($video) ? '' : 'blur-sm pointer-events-none' }}" {{ auth()->user()->canAccessVideo($video) ? 'controls' : '' }}>
                    <source src="{{ route('video.preview', $video->id) }}" type="video/mp4">
                </video>

                {{-- Overlay jika belum punya akses --}}
                @if(!auth()->user()->canAccessVideo($video))
                <div class="absolute inset-0 flex flex-col items-center justify-center bg-black/50 text-white">
                    <svg class="w-8 h-8 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.1.9-2 2-2h2a2 2 0 012 2v4m-6 0h6m-8 0h-2a2 2 0 01-2-2v-4a2 2 0 012-2h2" />
                    </svg>
                    <p class="text-sm font-medium">Akses diperlukan</p>
                </div>
                @endif
            </div>

            {{-- Content --}}
            <div class="px-4 pb-4 ">
                <h5 class="text-lg font-semibold text-gray-900 mb-2">
                    {{ $video->title }}
                </h5>

                <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                    {{ $video->description }}
                </p>



                {{-- Action --}}
                @if(auth()->user()->canAccessVideo($video))
                <span class="inline-flex items-center text-sm font-medium text-green-600">
                    ✔ Akses aktif
                </span>
                @else
                <button wire:click="requestAccess({{ $video->id }})" class="w-full inline-flex justify-center items-center gap-2
                       bg-brand text-white text-sm font-medium
                       rounded-lg px-4 py-2
                       hover:bg-brand-strong
                       focus:ring-4 focus:ring-brand-medium transition">
                    Minta Akses
                </button>
                @endif
            </div>
        </div>
        @empty
        <p class="text-center text-lg col-span-3 text-gray-500">
            Tidak ada video tersedia.
        </p>
        @endforelse

    </div>
</div>
