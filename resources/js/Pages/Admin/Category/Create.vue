<script setup
        lang="ts">

import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ICategory } from '@/Pages/Admin/Category/Interfaces/Icategory.interface';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';

defineOptions({
  layout: AdminLayout,
});

const { categories } = defineProps<{ categories: ICategory[] }>();

const category = ref({
  title: '',
  parent_id: null,
});

function storeCategory() {
  axios.post(route('admin.categories.store'), category.value)
      .then(res => {
        categories.push(res.data);
        category.value = {
          parent_id: null,
        };
      });
}
</script>

<template>
  <div class="mb-4">
    <Link :href="route('admin.categories.index')"
          class="inline-block py-2 px-3 bg-sky-600 border border-sky-700">
      Назад
    </Link>
  </div>
  <div class="mb-4">
    <input type="text"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Заголовок"
           v-model="category.title"
    >
  </div>
  <select v-model="category.parent_id"
          class="w-1/4">
    <option :value="null"
            disabled
            selected>
      Выберите категорию
    </option>
    <option v-for="category in categories"
            :key="category.id"
            :value="category.id">
      {{ category.title }}
    </option>
  </select>
  <div class="mb-4">
    <a href="#"
       class="inline-block py-2 px-3 bg-indigo-600 border border-indigo-700"
       @click.prevent="storeCategory()"
    >
      Создать
    </a>
  </div>
</template>

<style scoped>

</style>
