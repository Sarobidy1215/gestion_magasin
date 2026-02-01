<script setup>
    import { ref, computed } from 'vue'
    import { usePage, Link } from '@inertiajs/vue3'
    
    // Sidebar mobile
    const sidebarOpen = ref(false)
    
    // Récupération utilisateur
    const page = usePage()
    const user = page.props.auth.user
    
    // Rôles
    const isAdminOrStock = computed(() => Number(user?.role_id) === 1 || Number(user?.role_id) === 2)
    const isClient = computed(() => Number(user?.role_id) === 3)
    
    // Exemples de stats pour dashboard
    const stats = ref([
        { title: 'Produits en stock', value: 128, icon: '📦' },
        { title: 'Commandes en attente', value: 24, icon: '🛒' },
        { title: 'Clients actifs', value: 56, icon: '👥' },
    ])
    </script>
    
    <template>
    <div class="flex h-screen bg-gray-100">
      <!-- Sidebar -->
      <aside class="bg-white w-64 shadow-md flex-shrink-0 hidden md:flex flex-col justify-between">
        <div>
          <div class="px-6 py-4 flex items-center justify-center">
            <Link href="/">
              <img src="/storage/Image/logo.jpg" alt="Logo" class="h-16 w-auto object-contain" 
                   onerror="this.src='https://placehold.co/160x80?text=LOGO'" />
            </Link>
          </div>
          <nav class="flex-1 px-4 py-6 space-y-2">
            <Link href="/dashboard" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Tableau de bord</Link>
            <Link v-if="isAdminOrStock" href="/products" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Gestion des Produits</Link>
            <Link v-if="isAdminOrStock" href="/orders" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Gestion des Commandes</Link>
            <Link v-if="isAdminOrStock" href="/stocks" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Gestion de Stock</Link>
            <Link v-if="isClient" href="/catalogue" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Catalogue</Link>
            <Link v-if="isClient" href="/orders/my" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Mes commandes</Link>
          </nav>
        </div>
    
        <!-- Profil & Déconnexion -->
        <div class="px-4 py-6 border-t border-gray-200">
          <p class="text-gray-500 font-medium mb-2">{{ user?.name }}</p>
          <p class="text-gray-400 text-sm mb-4">{{ user?.email }}</p>
          <Link :href="route('profile.edit')" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 font-medium">Profil</Link>
          <Link :href="route('logout')" method="post" as="button" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 font-medium">Déconnexion</Link>
        </div>
      </aside>
    
      <!-- Main content -->
      <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 md:hidden">
          <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <span class="font-medium text-gray-700">{{ user?.name }}</span>
        </header>
    
        <!-- Page content -->
        <main class="flex-1 overflow-auto p-6">
          <slot />
    
          <!-- Stats dashboard -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
            <div v-for="stat in stats" :key="stat.title" class="bg-white shadow rounded-lg p-6 flex items-center space-x-4">
              <div class="text-3xl">{{ stat.icon }}</div>
              <div>
                <p class="text-gray-500 font-medium">{{ stat.title }}</p>
                <p class="text-xl font-bold">{{ stat.value }}</p>
              </div>
            </div>
          </div>
        </main>
      </div>
    
      <!-- Sidebar mobile drawer -->
      <transition enter-active-class="transition duration-300 ease-out" leave-active-class="transition duration-300 ease-in">
        <div v-if="sidebarOpen" class="fixed inset-0 bg-black bg-opacity-25 z-40 md:hidden" @click="sidebarOpen = false"></div>
      </transition>
    
      <transition enter-active-class="transition transform duration-300 ease-out" leave-active-class="transition transform duration-300 ease-in">
        <aside v-if="sidebarOpen" class="fixed inset-y-0 left-0 w-64 bg-white shadow-md z-50 md:hidden flex flex-col justify-between">
          <div>
            <div class="px-6 py-4 flex items-center justify-between">
              <Link href="/">
                <img src="/storage/Image/logo.jpg" alt="Logo" class="h-16 w-auto object-contain" 
                     onerror="this.src='https://placehold.co/160x80?text=LOGO'" />
              </Link>
              <button @click="sidebarOpen = false" class="text-gray-500 hover:text-gray-700">✕</button>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
              <Link href="/dashboard" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Tableau de bord</Link>
              <Link v-if="isAdminOrStock" href="/products" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Gestion des Produits</Link>
              <Link v-if="isAdminOrStock" href="/orders" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Gestion des Commandes</Link>
              <Link v-if="isAdminOrStock" href="/stocks" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Gestion de Stock</Link>
              <Link v-if="isClient" href="/catalogue" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Catalogue</Link>
              <Link v-if="isClient" href="/orders/my" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 font-medium">Mes commandes</Link>
            </nav>
          </div>
    
          <!-- Profil & Déconnexion mobile -->
          <div class="px-4 py-6 border-t border-gray-200">
            <p class="text-gray-500 font-medium mb-2">{{ user?.name }}</p>
            <p class="text-gray-400 text-sm mb-4">{{ user?.email }}</p>
            <Link :href="route('profile.edit')" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 font-medium">Profil</Link>
            <Link :href="route('logout')" method="post" as="button" class="block px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 font-medium">Déconnexion</Link>
          </div>
        </aside>
      </transition>
    </div>
    </template>
    