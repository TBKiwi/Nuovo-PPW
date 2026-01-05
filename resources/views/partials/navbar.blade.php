<nav class="bg-gray-800 text-white shadow">
    <div class="container mx-auto flex justify-between items-center px-4 py-3">
        <!-- Logo a sinistra -->
        <a href="{{ route('dashboard') }}" class="font-bold text-lg">Gestionale per Gruppi di Ricerca Universitari</a>

        <!-- Menu a destra -->
        <div class="flex items-center">
            @auth
                <span class="text-gray-200 mr-6">Ciao, {{ Auth::user()->name }} ({{ Auth::user()->role }})</span>
                <a href="{{ route('projects.index') }}" class="hover:text-gray-300 mr-6">Progetti</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:text-gray-300">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:text-gray-300 mr-6">Accedi</a>
                <a href="{{ route('register') }}" class="hover:text-gray-300">Registrati</a>
            @endauth
        </div>
    </div>
</nav>

