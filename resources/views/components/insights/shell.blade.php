@props(['title'])
<x-app-layout>
    <x-slot name="pageTitle">{{ $title }}</x-slot>
    <link rel="stylesheet" href="{{ asset('assets/css/insights.css') }}">
    <main class="insights">
        {{ $slot }}
    </main>
    @push('scripts')
        <script src="{{ asset('assets/js/pages/insights.js') }}"></script>
    @endpush
</x-app-layout>
