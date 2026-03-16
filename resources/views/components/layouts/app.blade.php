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
      </x-layout.header>
    </x-slot:header>

    <x-slot:menu>
      <x-side-bar>
        <x-slot:brand>
          <img
            src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg"
            alt="Logo" class="max-w-52" />
        </x-slot:brand>
        <x-side-bar.item text="Dashboard" icon="chart-bar" :route="route('dashboard')" />
        <x-slot:footer>
          <p class="text-xs text-gray-500 dark:text-gray-200">Teste Técnico - Performance
          </p>
        </x-slot:footer>
      </x-side-bar>
    </x-slot:menu>

    {{ $slot }}
  </x-layout>

  @livewireScripts
</body>

</html>
