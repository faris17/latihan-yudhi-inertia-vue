<script setup lang="ts">
import PaginationVue from '@/components/PaginationVue.vue';
import Button from '@/components/ui/button/Button.vue';
import { Table, TableBody, TableCaption, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'User',
        href: '/users',
    },
];

defineProps({
    users: Array,
});

const delUser = (id) => {
    if (confirm('Yakin ingin delete?')) {
        useForm({}).delete(route('users.destroy', id));
    }
};

</script>

<template>
    <Head title="User" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container p-4">
            <Link href="/users/create">
                <Button class="bg-blue-400">Add User</Button>
            </Link>

            <Table class="p-4">
                <TableCaption>A list of your recent invoices.</TableCaption>
                <TableHeader>
                    <TableRow>
                        <TableHead>No.</TableHead>
                        <TableHead class="w-[100px]"> Name </TableHead>
                        <TableHead>Email</TableHead>
                        <TableHead>Photo</TableHead>
                        <TableHead class="text-right"> Action </TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="(item, index) in users.data" :key="item.id">
                        <TableCell>{{ users.from +  index}}</TableCell>
                        <TableCell class="font-medium"> {{ item.name }} </TableCell>
                        <TableCell>{{ item.email }}</TableCell>
                        <TableCell>
                            <img v-if="item.photo" :src="`/storage/${item.photo}`" class="h-10 w-10 rounded-full" />
                        </TableCell>
                        <TableCell class="text-right">
                            <Link :href="route('users.edit', item.id)">Edit</Link>

                            |
                            <button @click="delUser(item.id)">Delete</button>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>

            <PaginationVue :links="users.links"/>
        </div>
    </AppLayout>
</template>
