<x-layouts.base>


    {{--@if(in_array(request()->route()->getName(), ['dashboard', 'profile', 'profile-example', 'users', 'bootstrap-tables', 'transactions',
    'buttons', 'forms', 'modals', 'notifications', 'typography', 'upgrade-to-pro', 'appointments']))--}}
    @if(auth()->user())

    {{-- Nav --}}
    @include('layouts.nav')
    {{-- SideNav --}}
    @include('layouts.sidenav')
    <main class="content">
        {{-- TopBar --}}
        @include('layouts.topbar')
        {{ $slot }}
        {{-- Footer --}}
        @include('layouts.footer')
    </main>

    {{-- Guest Layout --}}
    @elseif(request()->is('guest*'))
    @include('layouts.guest.sidenav')
    <main class="content">
        {{ $slot }}
        @include('layouts.guest.footer')
    </main>
    @else

    {{ $slot }}
    {{-- Footer --}}
    {{--@include('layouts.footer2')--}}


    {{--@elseif(in_array(request()->route()->getName(), ['404', '500', 'lock']))--}}

    {{-- $slot --}}

    @endif
</x-layouts.base>


