<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'User',
        href: '/users',
    },
];

const props = defineProps({
    user: Object
})

//useForm inertia = ref/reactive vuejs.
const form = useForm({
    name: props.user.name,
    email: props.user.email,
    photo: null
});

const submit = () => {
    form.put(route('users.update', props.user.id));
}

</script>

<template>
    <Head title="Create User" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container p-4">
            <Link href="/users">
                <Button class="bg-gray-400">Back to List User</Button>
            </Link>

            <div>
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label>Name</label>
                        <input v-model="form.name" type="text" class="w-full border p-2" />
                        <div v-if="form.errors.name" class="text-red-500">{{ form.errors.name }}</div>
                    </div>
                    <div>
                        <label>Email</label>
                        <input v-model="form.email" type="email" class="w-full border p-2" />
                        <div v-if="form.errors.email" class="text-red-500">{{ form.errors.email }}</div>
                    </div>
                    <div>
                        <label>Photo</label>
                        <img v-if="form.photo" :src="`/storage/${form.photo}`" class="h-10 w-10 rounded-full" />
                        <input type="file" @change="(e) => (form.photo = e.target.files[0])" />
                        <div v-if="form.errors.photo" class="text-red-500">{{ form.errors.photo }}</div>
                    </div>
                    <button type="submit" class="rounded bg-orange-500 px-4 py-2 text-white" :disabled="form.processing">Update</button>
                    <Link :href="route('users.index')" class="ml-2">Back</Link>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
