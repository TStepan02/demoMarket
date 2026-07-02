<script setup
        lang="ts">

import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';

defineOptions({
  layout: AdminLayout,
});

const productGroup = ref({
  title: '',
});

function storeProductGroup() {
  axios.post(route('admin.product-groups.store'), productGroup.value)
      .then(res => {
        productGroup.value = {
          title: '',
        };
      });
}

</script>

<template>
  <div class="mb-4">
    <Link :href="route('admin.product-groups.index')"
          class="inline-block py-2 px-3 bg-sky-600 border border-sky-700">
      Назад
    </Link>
  </div>
  <div class="mb-4">
    <input type="text"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Заголовок"
           v-model="productGroup.title"
    >
  </div>
  <div class="mb-4">
    <a href="#"
       class="inline-block py-2 px-3 bg-indigo-600 border border-indigo-700"
       @click.prevent="storeProductGroup()"
    >
      Создать
    </a>
  </div>
</template>

<style scoped>

</style>
