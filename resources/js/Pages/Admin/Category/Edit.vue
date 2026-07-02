<script setup
        lang="ts">

import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ICategory } from '@/Pages/Admin/Category/Interfaces/Icategory.interface';
import { Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import axios from 'axios';

defineOptions({
  layout: AdminLayout,
});

let { category, categories } = defineProps<{ category, categories: ICategory[] }>();
let success = ref(false);

function updateCategory() {
  axios.patch(route('admin.categories.update', category), category)
      .then(res => {
        success.value = true;
      });
}

watch(() => category, (newValue, oldValue) => {
  success.value = false;
}, { deep: true });
</script>

<template>
  <div>
    <div class="mb-4">
      <Link :href="route('admin.categories.index')"
            class="inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white">
        Назад
      </Link>
    </div>
    <div v-if="success"
         class="p-4 bg-green-100 mb-4">
      Успешно сохранено!
    </div>
    <div>
      <div class="mb-4">
        <input type="text"
               v-model="category.title"
               class="border border-gray-200 p-2 w-1/4"
               placeholder="Заголовок">
      </div>
      <div class="mb-4">
        <select v-model="category.parent_id"
                class="border border-gray-200 p-2 w-1/4">
          <option :value="null"
                  disabled
                  selected>Выберите категорию
          </option>
          <option v-for="category in categories"
                  :value="category.id">
            {{ category.title }}
          </option>
        </select>
      </div>
      <div class="mb-4">
        <a href="#"
           @click.prevent="updateCategory"
           class="inline-block py-2 px-3 bg-indigo-600 border border-indigo-700 text-white">
          Обновить
        </a>
      </div>
    </div>
  </div>
</template>

<style scoped>

</style>
