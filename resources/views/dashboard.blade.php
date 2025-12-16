<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">
                
                <h3 class="text-lg font-semibold mb-2">
                    Halo, {{ auth()->user()->name }} 👋
                </h3>

                <p class="text-gray-600 mb-6">
                    Role: 
                    <span class="font-medium capitalize">
                        {{ auth()->user()->role }}
                    </span>
                </p>

                @if(auth()->user()->role === 'admin')
                    <div class="bg-blue-50 border border-blue-200 p-4 rounded">
                        <p class="font-medium text-blue-700">
                            Anda login sebagai ADMIN
                        </p>
                        <p class="text-sm text-blue-600">
                            Anda dapat mengelola seluruh data sistem.
                        </p>
                    </div>
                @else
                    <div class="bg-green-50 border border-green-200 p-4 rounded">
                        <p class="font-medium text-green-700">
                            Anda login sebagai USER
                        </p>
                        <p class="text-sm text-green-600">
                            Anda hanya dapat melihat dan mengelola laporan sendiri.
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
