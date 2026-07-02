<script setup
        lang="ts">

import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';

defineOptions({
  layout: AdminLayout,
});

const { product } = defineProps<{ product }>();

</script>

<template>
  <div class="">
    <div class="mb-4">
      <Link :href="route('admin.products.index')"
            class="inline-block py-2 px-3 bg-sky-600 border border-sky-700">
        Назад
      </Link>
    </div>
    <div class="mb-4">
      <table>
        <tbody>
          <tr>
            <td>
              ID
            </td>
            <td>
              {{ product.id }}
            </td>
          </tr>
          <tr>
            <td>
              Заголовок
            </td>
            <td>
              {{ product.title }}
            </td>
          </tr>
          <tr>
            <td>
              Описание
            </td>
            <td>
              {{ product.description }}
            </td>
          </tr>
          <tr>
            <td>
              Контент
            </td>
            <td>
              {{ product.content }}
            </td>
          </tr>
          <tr>
            <td>
              Цена
            </td>
            <td>
              {{ product.price }}
            </td>
          </tr>
          <tr>
            <td>
              Старая цена
            </td>
            <td>
              {{ product.old_price }}
            </td>
          </tr>
          <tr>
            <td>
              Кол-во на складе
            </td>
            <td>
              {{ product.qty }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="mb-4 flex justify-between">
      <div class=""
           v-for="image in product.images"
           :key="image.localName">
        <img :src="image.url"
             :alt="product.title">
      </div>
    </div>
  </div>

</template>

<style scoped>

</style>
