<div class="flex flex-col min-h-screen">

    <div class="px-6 py-7 border-b border-slate-700">
        <h1 class="text-xl font-bold tracking-wide text-white">
            SARI-SARI
        </h1>
        <p class="text-xs text-slate-400 mt-1">
            STORE INVENTORY SYSTEM
        </p>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2">

        <p class="text-xs uppercase tracking-wider text-slate-500 px-3 mb-3">
            Main Menu
        </p>

        <a href="{{ route('dashboard') }}"
           class="block px-4 py-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            Dashboard
        </a>

        <a href="{{ route('products.index') }}"
           class="block px-4 py-3 rounded-lg transition {{ request()->routeIs('products.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            {{ Auth::user()->role === 'vendor' ? 'Product Management' : 'Browse Products' }}
        </a>

        @if (Auth::user()->role === 'vendor')

            <a href="{{ route('categories.index') }}"
               class="block px-4 py-3 rounded-lg transition {{ request()->routeIs('categories.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Categories
            </a>

            <a href="{{ route('stock-movements.index') }}"
               class="block px-4 py-3 rounded-lg transition {{ request()->routeIs('stock-movements.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                Stock Movements
            </a>

        @endif

        <a href="{{ route('orders.index') }}"
           class="block px-4 py-3 rounded-lg transition {{ request()->routeIs('orders.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            {{ Auth::user()->role === 'vendor' ? 'Orders' : 'My Orders' }}
        </a>

        <p class="text-xs uppercase tracking-wider text-slate-500 px-3 pt-6 pb-2">
            Account
        </p>

        <a href="{{ route('profile.edit') }}"
           class="block px-4 py-3 rounded-lg transition {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
            My Profile
        </a>

    </nav>

    <div class="border-t border-slate-700 p-5">

        <p class="font-semibold text-sm text-white">
            {{ Auth::user()->name }}
        </p>

        <p class="text-xs text-slate-400 truncate mt-1">
            {{ Auth::user()->email }}
        </p>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf

            <button type="submit"
                class="w-full text-left px-4 py-2 rounded-lg text-sm text-red-300 hover:bg-red-500 hover:text-white transition">
                Log Out
            </button>
        </form>

    </div>

</div>