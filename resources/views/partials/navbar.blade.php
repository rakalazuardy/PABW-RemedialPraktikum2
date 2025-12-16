<nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
        <div class="flex gap-6">
            <a href="/dashboard" class="text-gray-700 hover:text-blue-600 font-medium">
                Dashboard
            </a>

            @if(auth()->user()->role === 'admin')
                <a href="/lokasi" class="text-gray-700 hover:text-blue-600 font-medium">
                    Lokasi Sensor
                </a>
            @endif

            <a href="/laporan" class="text-gray-700 hover:text-blue-600 font-medium">
                Laporan
            </a>
        </div>

        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600">
                {{ auth()->user()->name }}
            </span>

            <a href="/profile" class="text-gray-700 hover:text-blue-600">
                Profile
            </a>

            <form method="POST" action="/logout">
                @csrf
                <button class="text-red-500 hover:text-red-700 font-medium">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
