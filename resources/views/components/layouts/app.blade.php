<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="tallstackui_darkTheme()">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>{{ $title ?? config('app.name') }}</title>

  <tallstackui:script />
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
  @livewireStyles
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body x-bind:class="{ 'dark bg-gray-700': darkTheme, 'bg-white': !darkTheme }">
  <x-layout>
    <x-slot:header>
      <x-layout.header>
        <x-slot:left>

          <x-theme-switch simple x-on:click="darkTheme = !darkTheme" />
        </x-slot:left>
        {{-- <x-slot:right>
          <x-dropdown text="Hello, {{ auth()->user()->name }}!">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <x-dropdown.items text="Logout" onclick="event.preventDefault(); this.closest('form').submit();" />
            </form>
          </x-dropdown>
        </x-slot:right> --}}
      </x-layout.header>
    </x-slot:header>

    <x-slot:menu>
      <x-side-bar>
        <x-side-bar.item text="Dashboard" icon="chart-bar" :route="route('dashboard')" />
        {{-- <x-side-bar.item text="Settings" icon="cog" :route="route('settings')" /> --}}
        <x-slot:footer>
          <p class="text-sm text-gray-500">v3.0.0</p>
        </x-slot:footer>
      </x-side-bar>
    </x-slot:menu>

    {{ $slot }}
  </x-layout>

  @livewireScripts
</body>

</html>
