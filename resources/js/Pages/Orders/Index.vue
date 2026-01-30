<script setup>
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
    import { Head, router, usePage } from '@inertiajs/vue3'
    import { ref } from 'vue'
    
    // Données Inertia
    const page = usePage()
    const commandes = page.props.commandes || []
    const clients = page.props.clients || []
    const produits = page.props.products || []
    
    // Modal ajout commande
    const showModal = ref(false)
    
    // Formulaire ajout commande
    const form = ref({
        client_id: '',
        produits: [
            { product_id: '', quantite: 1 }
        ]
    })
    
    const addLine = () => {
        form.value.produits.push({ product_id: '', quantite: 1 })
    }
    
    const removeLine = (index) => {
        form.value.produits.splice(index, 1)
    }
    
    const submit = () => {
        router.post(route('orders.manual.store'), form.value, {
            onSuccess: () => {
                showModal.value = false
                form.value = { client_id: '', produits: [{ product_id: '', quantite: 1 }] }
            }
        })
    }
    
    // Changer le statut d'une commande
    const updateStatus = (commandeId, status) => {
        router.patch(route('orders.updateStatus', commandeId), { status })
    }
    
    // Utils
    const formatPrice = (price) => new Intl.NumberFormat('fr-FR').format(price)
    const formatDate = (date) => new Date(date).toLocaleDateString('fr-FR')
    
    // Gestion des images produits
    const getImageUrl = (product) => {
        if (!product) return 'https://placehold.co/400x400?text=Image'
        if (product.image_url) return product.image_url
        if (product.image?.startsWith('http')) return product.image
        return `/storage/${product.image?.replace('public/', '')}`
    }
    </script>
    
    <template>
    <AuthenticatedLayout>
        <Head title="Gestion des commandes" />
    
        <!-- Bouton ajouter commande -->
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Gestion des commandes</h1>
            <button @click="showModal = true" class="px-4 py-2 bg-indigo-600 text-white rounded">
                + Ajouter une commande
            </button>
        </div>
    
        <!-- MODAL -->
        <div v-if="showModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl w-full max-w-3xl p-6">
                <h2 class="text-xl font-bold mb-4">Ajouter une commande</h2>
    
                <!-- Client -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Client</label>
                    <select v-model="form.client_id" class="w-full border rounded px-3 py-2">
                        <option value="">-- Choisir un client --</option>
                        <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.name }}</option>
                    </select>
                </div>
    
                <!-- Produits -->
                <div class="space-y-3">
                    <div v-for="(ligne, index) in form.produits" :key="index" class="flex gap-3">
                        <select v-model="ligne.product_id" class="flex-1 border rounded px-2">
                            <option value="">Produit</option>
                            <option v-for="p in produits" :key="p.id" :value="p.id">{{ p.name }}</option>
                        </select>
    
                        <input type="number" min="1" v-model="ligne.quantite" class="w-24 border rounded px-2" />
    
                        <button v-if="form.produits.length > 1" @click="removeLine(index)" class="text-red-600">✕</button>
                    </div>
                </div>
    
                <button @click="addLine" class="mt-3 text-indigo-600 text-sm">+ Ajouter un produit</button>
    
                <!-- Actions -->
                <div class="flex justify-end gap-3 mt-6">
                    <button @click="showModal = false" class="px-4 py-2 border rounded">Annuler</button>
                    <button @click="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Enregistrer</button>
                </div>
            </div>
        </div>
    
        <!-- Table des commandes -->
        <div class="overflow-x-auto bg-white rounded-xl shadow">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">Client</th>
                        <th class="p-3 text-left">Produits</th>
                        <th class="p-3 text-left">Total TTC</th>
                        <th class="p-3 text-left">Statut</th>
                        <th class="p-3 text-left">Date</th>
                    </tr>
                </thead>
    
                <tbody>
                    <tr v-for="commande in commandes" :key="commande.id" class="border-t align-top">
                        <td class="p-3 font-semibold">{{ commande.id }}</td>
                        <td class="p-3">{{ commande.client?.name ?? '—' }}</td>
                        <td class="p-3">
                            <ul class="space-y-1">
                                <li v-for="ligne in commande.lignes" :key="ligne.id" class="text-sm">
                                    <span class="font-medium">{{ ligne.product?.name }}</span>
                                    <span class="text-gray-500">— Qté {{ ligne.quantite }}</span>
                                    <span class="text-gray-500">({{ formatPrice(ligne.prix_unitaire) }} Ar)</span>
                                </li>
                            </ul>
                        </td>
                        <td class="p-3 font-bold">{{ formatPrice(commande.montant_ttc) }} Ar</td>
                        <td class="p-3">
                            <select class="border rounded px-2 py-1" :value="commande.status"
                                @change="updateStatus(commande.id, $event.target.value)">
                                <option value="en_attente">En attente</option>
                                <option value="en_cours">En cours</option>
                                <option value="livree">Livrée</option>
                                <option value="annulee">Annulée</option>
                            </select>
                        </td>
                        <td class="p-3 text-gray-500">{{ formatDate(commande.created_at) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AuthenticatedLayout>
    </template>
    