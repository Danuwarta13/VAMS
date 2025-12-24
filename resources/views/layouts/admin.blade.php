<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    {{-- Title --}}
    <title>{{ $title ?? 'Page Title' }}</title>

    @vite('resources/css/app.css')
</head>
<body>
    <nav class="fixed top-0 z-50 w-full bg-neutral-primary-soft border-b border-default">
        <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center justify-start rtl:justify-end">
                    {{-- Button mobile open sidebar --}}
                    @livewire('component.open-sidebar')

                    <a href="#" class="flex ms-2 md:me-24">
                        {{-- <img src="#" class="h-6 me-3" alt="FlowBite Logo" /> --}}
                        <span class="self-center text-lg font-semibold whitespace-nowrap ">VAMS</span>
                    </a>
                </div>

                <div class="flex justify-between gap-2.5">
                    {{-- DarkMode --}}
                    {{-- @livewire('component.theme-toggle') --}}

                    {{-- button Fullscreen --}}
                    {{-- @livewire('component.icon-fullscreen') --}}
                </div>
            </div>
        </div>
    </nav>

    {{-- Sidebar --}}
    @livewire('component.sidebad-admin')

    {{-- Main Content --}}
    {{ $slot }}
    {{-- end Main Content --}}

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>
</html>
