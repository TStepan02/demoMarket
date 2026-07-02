<script setup
        lang="ts"
        xmlns="http://www.w3.org/1999/html">

import MainLayout from '@/Layouts/MainLayout.vue';
import { Link } from '@inertiajs/vue3';

defineOptions({
  layout: MainLayout,
});

const { categories } = defineProps<{
  categories: [],
}>();
</script>

<template>
  <v-row density="comfortable">
    <v-col
        v-for="category in categories"
        :key="category.title"
    >
      <Link :href="route('client.categories.products.index', category.id)">
        <v-card class="ma-2">
          <v-img
              :src="category?.src"
              class="align-end"
              gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)"
              height="200px"
              cover
          >
            <v-card-title class="text-white"
                          v-text="category.title"></v-card-title>
          </v-img>
        </v-card>
      </Link>
    </v-col>
  </v-row>
</template>

<style scoped>

</style>
