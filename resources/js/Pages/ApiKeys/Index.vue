<template>
    <MusicLayout>
        <template #title>
            Mes clés API
        </template>

        <template #content>
            <div v-if="$page.props.newKey">
                Votre clé (seulement visible maintenant) : {{ $page.props.newKey }}
            </div>

            <form @submit.prevent="create">
                <input v-model="form.name" type="text" placeholder="Nom de la clé" required>
                <input type="submit" value="Créer">
                <div class="text-red-500 text-sm">{{ form.errors.name }}</div>
            </form>

            <div
                v-for="apiKey in apiKeys"
                :key="apiKey.uuid"
            >
                {{ apiKey.name }} -
                <button @click="rename(apiKey)">
                    Modifier
                </button> -
                <Link
                    :href="route('api-keys.destroy', { api_key: apiKey.uuid })"
                    as="button"
                    method="delete"
                    preserve-scroll
                >
                    Supprimer
                </Link>
            </div>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';

    export default {
        name: 'Index',
        components: {
            MusicLayout,
        },
        props: {
            apiKeys: Array,
        },
        data() {
            return {
                form: this.$inertia.form({
                    name: '',
                }),
            }
        },
        methods: {
            create() {
                this.form.post(route('api-keys.store'), {
                    onSuccess: () => this.form.reset(),
                });
            },
            rename(apiKey) {
                const name = prompt('Nouveau nom', apiKey.name);

                if (name) {
                    this.$inertia.put(route('api-keys.update', { api_key: apiKey.uuid }), { name });
                }
            },
        },
    }
</script>
