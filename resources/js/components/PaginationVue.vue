<script setup lang="ts">
import {
  Pagination,
  PaginationContent,
  PaginationEllipsis,
  PaginationItem,
  PaginationNext,
  PaginationPrevious,
} from '@/components/ui/pagination'
import { Link, usePage } from '@inertiajs/vue3';

// defineProps({
//     links: Array
// });

const data = usePage().props.users;

</script>


<template>
  <Pagination>
    <PaginationContent>
      <!-- Previous -->
       <!-- tidak gunakan previous/next bawaan vue karena ada sedikit issue -->
      <span
        v-if="data.links[0]?.url"
        class="px-3 py-1 text-sm text-blue-600 hover:underline cursor-pointer"
      >
        <Link :href="data.links[0].url" preserve-scroll>Previous</Link>
      </span>
      <span
        v-else
        class="px-3 py-1 text-sm text-gray-400 cursor-not-allowed"
      >
        Previous
      </span>

      <!-- Numbered pages -->
       <!-- data.links.slice(1, -1) bagian ini artinya kita ambil array data.links hanya index ke-1 dan yang terakhir dikurangi 1. -->
      <template v-for="(item, index) in data.links.slice(1, -1)" :key="index">
        <PaginationItem :is-active="item.active">
          <span
            v-if="item.active"
            v-html="item.label"
            class="px-3 py-1 rounded bg-blue-500 text-white"
          />
          <Link
            v-else
            :href="item.url"
            preserve-scroll
            class="px-3 py-1 rounded hover:bg-gray-100"
          >
            <span v-html="item.label" />
          </Link>
        </PaginationItem>
      </template>

      <!-- Next -->
      <span
        v-if="data.links[data.links.length-1]?.url"
        class="px-3 py-1 text-sm text-blue-600 hover:underline cursor-pointer"
      >
        <Link :href="data.links[data.links.length-1].url" preserve-scroll>Next</Link>
      </span>
      <span
        v-else
        class="px-3 py-1 text-sm text-gray-400 cursor-not-allowed"
      >
        Next
      </span>
    </PaginationContent>
  </Pagination>
</template>

