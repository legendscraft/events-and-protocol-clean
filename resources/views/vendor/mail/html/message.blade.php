<x-mail::layout>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="config('app.url')">
            <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 20px 0;">
                <img src="https://library.strathmore.edu/application/files/6216/7759/2254/logo_sm.png"  alt=" " style="width: 150px; max-width: 100%; margin-bottom: 1px;">
            </div>
                            <div style="font-size: 18px; color: #111810;">{{ config('app.name') }}</div>
        </x-mail::header>
    </x-slot:header>

    {{-- Body --}}
    {{ $slot }}

    {{-- Subcopy --}}
    @isset($subcopy)
        <x-slot:subcopy>
            <x-mail::subcopy>
                {{ $subcopy }}
            </x-mail::subcopy>
        </x-slot:subcopy>
    @endisset

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer>
            © {{ date('Y') }} {{ config('app.name') }}. @lang('All rights reserved.')
        </x-mail::footer>
    </x-slot:footer>
</x-mail::layout>
