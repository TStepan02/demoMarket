<script setup
        lang="ts">

import ProductItem from '@/Components/Client/Product/ProductItem.vue';
import MainLayout from '@/Layouts/MainLayout.vue';
import { Link } from '@inertiajs/vue3';

defineOptions({
  layout: MainLayout,
});

const { products } = defineProps<{ products: [] }>();
</script>

<template>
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
    <div class="grid grid-cols-3 gap-4">
      <ProductItem v-for="product in products"
                   :product="product">
      </ProductItem>
    </div>
  </article>
</template>

<style scoped>

</style>
