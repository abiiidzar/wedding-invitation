@extends('layouts.admin')

@section('content')
    @php
        $activeSection = match (true) {
            request()->routeIs('workspace.editor') => 'editor',
            request()->routeIs('workspace.guests.*') => 'guests',
            request()->routeIs('workspace.responses') => 'responses',
            default => 'overview',
        };
    @endphp

    <div class="mx-auto max-w-7xl space-y-6">
        <x-workspace.header :invitation="$invitation" :back-url="route('dashboard')" />
        <x-workspace.navigation :invitation="$invitation" :active="$activeSection" />
        <x-workspace.form-errors />
        @yield('workspace-content')
    </div>
@endsection
