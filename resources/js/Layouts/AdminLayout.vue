<script setup
        lang="ts">

import { Link } from '@inertiajs/vue3';
</script>

<template>
  <v-app>
    <section class="w-full border-b border-gray-100 p-4">
      <header>
        Market Admin
      </header>
    </section>
    <section class="flex">
      <aside class="w-1/4 min-h-screen bg-indigo-50">
        <nav class="flex flex-col">
          <Link :href="route('dashboard')"
                class="p-4 border-b border-gray-600">
            Дашборд
          </Link>
          <Link :href="route('admin.product-groups.index')"
                class="p-4 border-b border-gray-600">
            Группа продуктов
          </Link>
          <Link :href="route('admin.products.index')"
                class="p-4 border-b border-gray-600">
            Продукты
          </Link>
          <Link :href="route('admin.categories.index')"
                class="p-4 border-b border-gray-600">
            Категории
          </Link>
          <Link :href="route('admin.params.index')"
                class="p-4 border-b border-gray-600">
            Характеристики
          </Link>
        </nav>
      </aside>
      <article class="w-3/4 bg-gray-50">
        <slot/>
      </article>
    </section>
    <section>
      <footer>

      </footer>
    </section>
  </v-app>
</template>

<style scoped>

</style>
