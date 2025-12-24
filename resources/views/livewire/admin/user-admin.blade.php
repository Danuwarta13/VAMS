<div class="min-h-screen bg-neutral-primary-soft lg:ml-64 mt-14 p-4">
    <div wire:poll.2500ms class="p-4 border border-default border-dashed rounded-base">

        {{-- Title --}}
        <div class=" flex justify-between mb-2">
            <div class="mb-2">
                <h1 class="text-lg font-bold tracking-tight text-heading md:text-lg lg:text-xl">User Administration</h1>
                <p class="my-0.5 text-slate-500 text-sm">
                    Manage user accounts.
                </p>
            </div>
        </div>

        {{-- Content --}}

        <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}">

            {{-- Nama User --}}
            <div>
                <label for="name" class="block mb-2 text-sm font-semibold text-gray-700">Nama User</label>
                <input wire:model="name" type="text" id="name" class="w-full mb-2 px-3 py-2.5 text-sm rounded-lg border border-default-medium bg-neutral-secondary-medium text-heading
                           focus:ring-blue-500 focus:border-blue-500 shadow-sm" />
                @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block mb-2 text-sm font-semibold text-gray-700">Email</label>
                <input wire:model="email" type="text" id="email" class="w-full mb-2 px-3 py-2.5 text-sm rounded-lg border border-default-medium bg-neutral-secondary-medium text-heading
                           focus:ring-blue-500 focus:border-blue-500 shadow-sm" />
                @error('email')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block mb-2 text-sm font-semibold text-gray-700">Password</label>
                <input wire:model="password" type="password" id="password" class="w-full mb-4 px-3 py-2.5 text-sm rounded-lg border border-default-medium bg-neutral-secondary-medium text-heading
                           focus:ring-blue-500 focus:border-blue-500 shadow-sm" />
                @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit Button --}}
            <div class="mt-4 flex justify-start gap-2">
                <button type="submit" wire:loading.attr="disabled" wire:target="video_file" class="bg-blue-600 text-white px-4 py-2 rounded disabled:opacity-50">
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


    <div class="p-4 border border-default border-dashed rounded-base mt-6">

        {{-- Title --}}
        <div class=" text-center ">
            <h1 class=" text-lg font-bold tracking-tight text-heading md:text-lg lg:text-2xl">Data Users</h1>
            <p class=" text-lg font-normal text-body lg:text-sm sm:px-16 xl:px-48">Here at Flowbite we focus on markets where technology.</p>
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
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse ($users as $user)
                <tr>
                    <td class="px-4 py-3">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-center">{{ $user->email }}</td>
                    <td class="px-4 py-3 space-x-2 text-center">
                        <button wire:click="edit({{ $user->id }})" class="text-blue-600 hover:text-white border border-blue-600 hover:bg-blue-600 px-3 py-1 rounded text-sm">Edit</button>
                        <button type="button" wire:click="confirmDelete({{ $user->id }})" class="text-red-600 hover:text-white border border-red-600 hover:bg-red-600 px-3 py-1 rounded text-sm">
                            Delete
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center py-6 text-gray-500">
                        Data Users belum ada
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
        <div class="mt-6">
            {{ $users->links() }}
        </div>

        {{-- Modal Konfirmasi Delete --}}
        @if ($deleteId)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white p-4 rounded w-80">
                <p class="mb-4">Yakin ingin menghapus user ini?</p>
                <div class="flex justify-end gap-2">
                    <button wire:click="$set('deleteId', null)" class="px-3 py-1 border rounded">Cancel</button>
                    <button wire:click="deleteConfirmed" class="px-3 py-1 bg-red-600 text-white rounded">Hapus</button>
                </div>
            </div>
        </div>
        @endif

    </div>

</div>
