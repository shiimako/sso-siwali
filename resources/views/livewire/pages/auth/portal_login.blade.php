<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component {}; ?>

<div>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if (session('error'))
    <div class="mb-4">
        <div class="text-sm text-red-600 bg-red-100 border border-red-300 rounded-md p-3">
            {{ session('error') }}
        </div>
    </div>
    @endif

    <div class="mb-6 text-center">
        <h3 class="text-lg font-semibold text-gray-800">
            Login Terpusat
        </h3>
        <p class="text-sm text-gray-500 mt-1">
            Silakan masuk menggunakan akun SSO Anda.
        </p>
    </div>

    <div class="mt-6">
        <a href="{{ config('services.sso.login') }}"
            class="group relative w-full flex justify-center py-3 px-4 border border-transparent 
                   text-sm font-semibold rounded-md text-white bg-[#024CAA] hover:bg-[#023b85] 
                   focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#024CAA] 
                   transition duration-150 ease-in-out shadow-md">

            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                <svg class="h-5 w-5 text-blue-300 group-hover:text-blue-100 transition ease-in-out duration-150"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd" />
                </svg>
            </span>

            Masuk dengan SSO
        </a>
    </div>

    <div class="mt-6">
        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-white text-gray-500">
                    Informasi
                </span>
            </div>
        </div>

        <div class="mt-4 text-center">
            <p class="text-xs text-gray-500">
                Sistem menggunakan autentikasi satu pintu (Single Sign-On).
                Anda tidak perlu membuat akun lokal secara manual.
            </p>
        </div>
    </div>
</div>