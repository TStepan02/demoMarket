<script setup
        lang="ts">

import { Link } from '@inertiajs/vue3';

const { current, breadcrumbs } = defineProps<{ current: string, breadcrumbs: [] }>();

</script>

<template>
  <div class="mb-4">
    <Link :href="route('client.categories.index')">
      Категории
    </Link>
    <span>
      /
    </span>
    <template v-for="breadcrumb in breadcrumbs">
      <Link :href="route('client.categories.products.index', breadcrumb.id)">
        {{ breadcrumb.title }}
      </Link>
      <span>
        /
      </span>
    </template>
    <span>
      {{ current.title }}
    </span>
  </div>
</template>

<style scoped>

</style>
