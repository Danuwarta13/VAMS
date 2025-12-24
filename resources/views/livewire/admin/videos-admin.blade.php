<div class="min-h-screen bg-neutral-primary-soft lg:ml-64 mt-14 p-4">
    <div class="p-4 border border-default border-dashed rounded-base">

        {{-- Title --}}
        <div class=" flex justify-between mb-2">
            <div class="mb-2">
                <h1 class="text-lg font-bold tracking-tight text-heading md:text-lg lg:text-xl">Tambah Data Videos</h1>
                <p class="my-0.5 text-slate-500 text-sm">
                    Pastika semua inputan terisi dengan benar.
                </p>
            </div>
        </div>

        {{-- Form --}}
        <form wire:submit.prevent="save">

            {{-- Judul Video --}}
            <div>
                <label for="title" class="block mb-2 text-sm font-semibold text-gray-700">Judul Video</label>
                <input wire:model="title" type="text" id="title" class="w-full mb-2 px-3 py-2.5 text-sm rounded-lg border border-default-medium bg-neutral-secondary-medium text-heading
                           focus:ring-blue-500 focus:border-blue-500 shadow-sm" />
                @error('title')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description Video --}}
            <div>
                <label for="description" class="block mb-2 text-sm font-semibold text-gray-700">Description Video</label>
                <input wire:model="description" type="text" id="description" class="w-full mb-2 px-3 py-2.5 text-sm rounded-lg border border-default-medium bg-neutral-secondary-medium text-heading
                           focus:ring-blue-500 focus:border-blue-500 shadow-sm" />
                @error('description')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Video File --}}
            <p class="text-sm font-semibold text-gray-700 mb-2">Upload Video</p>
            <div class="flex items-center justify-center w-full mb-3">
                <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-64 bg-neutral-secondary-medium border border-dashed border-default-strong rounded-base cursor-pointer hover:bg-neutral-tertiary-medium">
                    <div class="flex flex-col items-center justify-center text-body pt-5 pb-6">
                        <svg class="w-8 h-8 mb-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h3a3 3 0 0 0 0-6h-.025a5.56 5.56 0 0 0 .025-.5A5.5 5.5 0 0 0 7.207 9.021C7.137 9.017 7.071 9 7 9a4 4 0 1 0 0 8h2.167M12 19v-9m0 0-2 2m2-2 2 2" /></svg>
                        <p class="mb-2 text-sm"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                        <p class="text-xs">Video (MAX. 800x400px)</p>
                    </div>
                    <input wire:model="video_file" id="dropzone-file" type="file" class="hidden" />
                </label>
            </div>

            {{-- Upload Loading --}}
            <div wire:loading wire:target="video_file" class="mt-2 text-sm text-gray-500">
                Uploading video...
            </div>

            @if ($isEdit && $oldVideo && !$video_file)
            <div class="mt-4 mb-2 max-w-md">
                <p class="text-xs text-gray-500 mb-2">Video saat ini</p>

                <video controls preload="metadata" class="w-full h-48 bg-black rounded">
                    <source src="{{ route('admin.videos.stream', $videoId) }}" type="video/mp4">
                </video>
            </div>
            @endif

            {{-- Preview Video --}}
            @if ($video_file)
            <div class="mt-4 mb-2 max-w-md">
                <p class="my-2 text-xs text-gray-500">
                    Preview sementara sebelum disimpan
                </p>
                <div class="relative rounded-lg border shadow-sm overflow-hidden">


                    {{-- Video Preview --}}
                    <video controls class="w-full h-48 object-cover bg-black">
                        <source src="{{ $video_file->temporaryUrl() }}" type="{{ $video_file->getMimeType() }}">
                    </video>

                    {{-- Remove Button --}}
                    <button type="button" wire:click="$set('video_file', null)" class="absolute top-2 right-2 bg-red-600 text-white text-xs px-2 py-1 rounded hover:bg-red-700">
                        Hapus
                    </button>
                </div>


            </div>
            @endif

            <div class="mt-4 flex justify-start gap-2">
                <button type="submit" wire:loading.attr="disabled" wire:target="video_file" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded disabled:opacity-50">
                    {{ $isEdit ? 'Update' : 'Simpan' }}
                </button>

                @if($isEdit)
                <button type="button" wire:click="resetForm" class="bg-gray-500 text-white px-4 py-2 rounded">
                    Batal
                </button>
                @endif
            </div>

        </form>
    </div>

    {{-- Data Video --}}
    <div class="p-4 border border-default border-dashed rounded-base mt-6">

        {{-- Title --}}
        <div class=" text-center ">
            <h1 class=" text-lg font-bold tracking-tight text-heading md:text-lg lg:text-2xl">Data Videos</h1>
            {{-- <p class=" text-lg font-normal text-body lg:text-sm sm:px-16 xl:px-48"></p> --}}
        </div>

        {{-- Search --}}
        <div class="p-2 flex items-center justify-between">
            <form wire:submit.prevent="search" action="">
                <label for="input-group-1" class="sr-only">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" /></svg>
                    </div>
                    <input wire:model.live.debounce.250ms="search" type="search" id="input-group-1" class="block w-full max-w-96 ps-9 pe-3 py-2 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand px-3 shadow-xs placeholder:text-body" placeholder="Search">
                </div>
            </form>

        </div>

        {{-- Tabel List --}}
        <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-sm">
                <tr>
                    <th class="px-4 py-3 text-left">Judul</th>
                    <th class="px-4 py-3">Description</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse ($videos as $video)
                <tr>
                    <td class="px-4 py-3">{{ $video->title }}</td>
                    <td class="px-4 py-3 text-center">{{ $video->description }}</td>
                    <td class="px-4 py-3 space-x-2 text-center">
                        <button wire:click="edit({{ $video->id }})" class="text-blue-600 hover:text-white border border-blue-600 hover:bg-blue-600 px-3 py-1 rounded text-sm">Edit</button>
                        <button type="button" wire:click="confirmDelete({{ $video->id }})" class="text-red-600 hover:text-white border border-red-600 hover:bg-red-600 px-3 py-1 rounded text-sm">
                            Delete
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center py-6 text-gray-500">
                        Data video belum ada
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
        <div class="mt-6">
            {{ $videos->links() }}
        </div>

        @if ($deleteId)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white p-4 rounded shadow w-80">
                <p class="mb-4 text-sm">Yakin ingin menghapus video ini?</p>
                <div class="flex justify-end gap-2">
                    <button wire:click="$set('deleteId', null)" class="px-3 py-1 border rounded">
                        Cancel
                    </button>
                    <button wire:click="deleteConfirmed" class="px-3 py-1 bg-red-600 text-white rounded">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
        @endif

    </div>

</div>
