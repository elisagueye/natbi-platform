<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- App Name or Home -->
                <div class="shrink-0 flex items-center text-lg font-bold text-gray-700">
                    <a href="{{ route('dashboard') }}">Nat-Bi</a>
                </div>

                <!-- Navigation Links -->
                @auth
                    @php $role = Auth::user()->role; @endphp

                    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            Tableau de bord
                        </x-nav-link>

                        @if($role === 'membre')
                            <x-nav-link :href="route('projets.create')" :active="request()->routeIs('projets.create')">
                                Soumettre projet
                            </x-nav-link>
                            <x-nav-link :href="route('produits.index')" :active="request()->routeIs('produits.index')">
                                Mes produits
                            </x-nav-link>
                        @elseif($role === 'client')
                            <x-nav-link :href="route('catalogue.index')" :active="request()->routeIs('catalogue.index')">
                                Catalogue
                            </x-nav-link>
                            <x-nav-link :href="route('commandes.client')" :active="request()->routeIs('commandes.client')">
                                Mes commandes
                            </x-nav-link>
                        @elseif($role === 'investisseur')
                            <x-nav-link :href="route('projets.index')" :active="request()->routeIs('projets.index')">
                                Projets disponibles
                            </x-nav-link>
                            <x-nav-link :href="route('investissements.index')" :active="request()->routeIs('investissements.index')">
                                Investissements
                            </x-nav-link>
                        @elseif($role === 'admin')
                           

    <!-- Livraisons -->
    <x-nav-link :href="route('admin.livraisons.index')" :active="request()->routeIs('admin.livraisons.*')">
        <i class="bi bi-truck me-1"></i> Livraisons
    </x-nav-link>

    <!-- Activités -->
    <x-nav-link :href="route('admin.activites.index')" :active="request()->routeIs('admin.activites.*')">
        <i class="bi bi-calendar-check me-1"></i> Activités
    </x-nav-link>

    <!-- Participations -->
    <x-nav-link :href="route('admin.participations.index')" :active="request()->routeIs('admin.participations.index')">
        <i class="bi bi-people-fill me-1"></i> Participations
    </x-nav-link>

    <!-- Projets -->
    <x-nav-link :href="route('admin.projets.index')" :active="request()->routeIs('admin.projets.*')">
        <i class="bi bi-folder me-1"></i> Projets
    </x-nav-link>

    <!-- Rapports -->
    <x-nav-link :href="route('admin.rapports.index')" :active="request()->routeIs('admin.rapports.*')">
        <i class="bi bi-file-earmark-bar-graph me-1"></i> Rapports
    </x-nav-link>

    <!-- Utilisateurs -->
    <x-nav-link :href="route('admin.utilisateurs.index')" :active="request()->routeIs('admin.utilisateurs.*')">
        <i class="bi bi-person-lines-fill me-1"></i> Utilisateurs
    </x-nav-link>

    <!-- Inscriptions -->
   <x-nav-link :href="route('admin.validations.index')" :active="request()->routeIs('admin.validations.*')">
        <i class="bi bi-person-plus me-1"></i> Inscriptions
        @php
            $pendingCount = auth()->check() && auth()->user()->role === 'admin' 
                ? \App\Models\User::where('valide', false)->count() 
                : 0;
        @endphp
        @if($pendingCount > 0)
            <span class="badge bg-danger ms-2">{{ $pendingCount }}</span>
        @endif
    </x-nav-link>
                        @endif
                    </div>
                @endauth
            </div>

            <!-- Settings Dropdown -->
            @auth
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Se déconnecter
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            @endauth

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    @auth
        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
            <div class="pt-2 pb-3 space-y-1">
                
                @if($role === 'membre')
                    <x-responsive-nav-link :href="route('projets.create')">Soumettre projet</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('produits.index')">Mes produits</x-responsive-nav-link>
                @elseif($role === 'client')
                    <x-responsive-nav-link :href="route('catalogue.index')">Catalogue</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('commandes.client')">Mes commandes</x-responsive-nav-link>
                @elseif($role === 'investisseur')
                    <x-responsive-nav-link :href="route('projets.index')">Projets</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('investissements.index')">Investissements</x-responsive-nav-link>
                @elseif($role === 'admin')
                   <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
        <i class="bi bi-speedometer2 me-1"></i> Tableau de bord
    </x-nav-link>

    <!-- Livraisons -->
    <x-nav-link :href="route('admin.livraisons.index')" :active="request()->routeIs('admin.livraisons.*')">
        <i class="bi bi-truck me-1"></i> Livraisons
    </x-nav-link>

    <!-- Activités -->
    <x-nav-link :href="route('admin.activites.index')" :active="request()->routeIs('admin.activites.*')">
        <i class="bi bi-calendar-check me-1"></i> Activités
    </x-nav-link>

    <!-- Participations -->
    <x-nav-link :href="route('admin.participations.index')" :active="request()->routeIs('admin.participations.index')">
        <i class="bi bi-people-fill me-1"></i> Participations
    </x-nav-link>

    <!-- Projets -->
    <x-nav-link :href="route('admin.projets.index')" :active="request()->routeIs('admin.projets.*')">
        <i class="bi bi-folder me-1"></i> Projets
    </x-nav-link>

    <!-- Rapports -->
    <x-nav-link :href="route('admin.rapports.index')" :active="request()->routeIs('admin.rapports.*')">
        <i class="bi bi-file-earmark-bar-graph me-1"></i> Rapports
    </x-nav-link>

    <!-- Utilisateurs -->
    <x-nav-link :href="route('admin.utilisateurs.index')" :active="request()->routeIs('admin.utilisateurs.*')">
        <i class="bi bi-person-lines-fill me-1"></i> Utilisateurs
    </x-nav-link>

    <!-- Inscriptions -->
   <x-nav-link :href="route('admin.validations.index')" :active="request()->routeIs('admin.validations.*')">
        <i class="bi bi-person-plus me-1"></i> Inscriptions
        @php
            $pendingCount = auth()->check() && auth()->user()->role === 'admin' 
                ? \App\Models\User::where('valide', false)->count() 
                : 0;
        @endphp
        @if($pendingCount > 0)
            <span class="badge bg-danger ms-2">{{ $pendingCount }}</span>
        @endif
    </x-nav-link>
                @endif
            </div>

            <!-- Responsive Settings -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">Profil</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            Se déconnecter
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        </div>
    @endauth
</nav>
