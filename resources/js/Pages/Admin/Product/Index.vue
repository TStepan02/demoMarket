<script setup
        lang="ts">

import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import ProductItem from '@/Components/Admin/Product/ProductItem.vue';

defineOptions({
  layout: AdminLayout,
});

const { products } = defineProps<{ products: [] }>();
let productsData = ref(products);

function updateProductsData(product) {
  if (product.parent_id) {
    productsData.value.forEach(productData => {
      if (productData.id === product.parent_id) {
        productData.children = productData.children
            .filter(child => child.id !== product.id);
      }
    });

    return;
  }

  productsData.value = productsData.value.filter(c => c.id !== product.id);
}
</script>

<template>
  <div>
    <div class="mb-4">
      <Link :href="route('admin.products.create')"
            class="inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white">
        Добавить
      </Link>
    </div>
    <div>
      <table class="border-collapse border border-gray-200 table-auto w-full text-sm">
        <thead class="bg-gray-100 dark:bg-slate-800">
          <tr>
            <th class="text-center border-b dark:border-slate-600 font-medium p-4 pb-3 text-slate-400 dark:text-slate-200">
              ID
            </th>
            <th class="text-center border-b dark:border-slate-600 font-medium p-4 pb-3 text-slate-400 dark:text-slate-200">
              Заголовок
            </th>
            <th class="text-center border-b dark:border-slate-600 font-medium p-4 pb-3 text-slate-400 dark:text-slate-200">
              Цена
            </th>
            <th class="text-center border-b dark:border-slate-600 font-medium p-4 pb-3 text-slate-400 dark:text-slate-200">
              Склад
            </th>
            <th class="text-center border-b dark:border-slate-600 font-medium p-4 pb-3 text-slate-400 dark:text-slate-200">
              Действия
            </th>
            <th class="text-center border-b dark:border-slate-600 font-medium p-4 pb-3 text-slate-400 dark:text-slate-200">
              Продукты
            </th>
          </tr>
        </thead>
        <tbody class="bg-white dark:bg-slate-800">
          <template v-for="product in productsData">
            <ProductItem @product_deleted="updateProductsData"
                         :product="product">
            </ProductItem>
            <template v-if="product.children"
                      v-for="productChild in product.children">
              <ProductItem @product_deleted="updateProductsData"
                           :product="productChild">
              </ProductItem>
            </template>
          </template>
        </tbody>
      </table>
    </div>
  </div>
</template>

<style scoped>

</style>
