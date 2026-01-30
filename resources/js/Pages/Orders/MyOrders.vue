<template>
    <GuestLayout>
        <Head title="Mes commandes" />

        <div class="container mx-auto p-4">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Mes commandes</h1>

                <!-- Déconnexion DANS la page -->
                <button
                    @click="logout"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700"
                >
                    Déconnexion
                </button>
            </div>

            <!-- Aucune commande -->
            <div v-if="commandes.length === 0" class="text-center py-12">
                <p class="text-slate-400 text-lg">
                    Vous n'avez encore passé aucune commande.
                </p>
            </div>

            <!-- Liste commandes -->
            <div v-else class="space-y-6">
                <div
                    v-for="commande in commandes"
                    :key="commande.id"
                    class="bg-white rounded-2xl shadow p-4 border"
                >
                    <!-- En-tête -->
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <p class="font-bold">
                                Commande n° {{ commande.id }}
                            </p>
                            <p class="text-sm text-slate-500">
                                Date : {{ formatDate(commande.created_at) }}
                            </p>
                        </div>

                        <span
                            :class="[
                                'px-3 py-1 rounded-full text-sm font-semibold',
                                statusClass(commande.status)
                            ]"
                        >
                            {{ statusLabel(commande.status) }}
                        </span>
                    </div>

                    <!-- Lignes -->
                    <div class="space-y-2">
                        <div
                            v-for="ligne in commande.lignes"
                            :key="ligne.id"
                            class="flex items-center justify-between p-2 border-b last:border-b-0"
                        >
                            <div class="flex items-center gap-3">
                                <img
                                    :src="getImageUrl(ligne.product)"
                                    class="w-16 h-16 object-cover rounded-lg border"
                                    @error="handleImageError"
                                />
                                <div>
                                    <p class="font-medium">
                                        {{ ligne.product?.name }}
                                    </p>
                                    <p class="text-sm text-slate-500">
                                        Quantité : {{ ligne.quantite }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-right">
                                <p class="font-semibold">
                                    {{ formatPrice(ligne.prix_unitaire) }} Ar
                                </p>
                                <p class="text-sm text-slate-500">
                                    Total : {{ formatPrice(ligne.prix_total) }} Ar
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Totaux -->
                    <div class="mt-4 flex justify-end gap-6 font-bold text-lg">
                        <p>HT : {{ formatPrice(commande.montant_ht) }} Ar</p>
                        <p>TVA : {{ formatPrice(commande.tva) }} Ar</p>
                        <p>TTC : {{ formatPrice(commande.montant_ttc) }} Ar</p>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import { Head, router, usePage } from '@inertiajs/vue3'

const { props } = usePage()
const commandes = props.commandes || []

const logout = () => {
    router.post('/logout')
}

/* Utils */
const formatPrice = (price) =>
    new Intl.NumberFormat('fr-FR').format(price)

const formatDate = (date) =>
    new Date(date).toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })

const statusLabel = (status) => {
    switch (status) {
        case 'en_attente': return 'En attente'
        case 'en_cours': return 'En cours'
        case 'livree': return 'Livrée'
        case 'annulee': return 'Annulée'
        default: return status
    }
}

const statusClass = (status) => {
    switch (status) {
        case 'en_attente': return 'bg-yellow-100 text-yellow-800'
        case 'en_cours': return 'bg-blue-100 text-blue-800'
        case 'livree': return 'bg-green-100 text-green-800'
        case 'annulee': return 'bg-red-100 text-red-800'
        default: return 'bg-gray-100 text-gray-800'
    }
}

/* Images */
const getImageUrl = (product) => {
    if (!product) return 'https://placehold.co/400x400?text=Image'
    if (product.image_url) return product.image_url
    if (product.image?.startsWith('http')) return product.image
    return `/storage/${product.image?.replace('public/', '')}`
}

const handleImageError = (e) => {
    e.target.src = 'https://placehold.co/400x400?text=Image'
}
</script>
