<script setup
        lang="ts">

import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import axios from 'axios';

defineOptions({
  layout: AdminLayout,
});

let { param, filterTypes } = defineProps<{ param, filterTypes: [] }>();
let success = ref(false);

function updateParam() {
  axios.patch(route('admin.params.update', param), param)
      .then(res => {
        success.value = true;
      });
}

watch(() => param, (newValue, oldValue) => {
  success.value = false;
}, { deep: true });
</script>

<template>
  <div>
    <div class="mb-4">
      <Link :href="route('admin.params.index')"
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
               v-model="param.title"
               class="border border-gray-200 p-2 w-1/4"
               placeholder="Заголовок">
      </div>
      <div class="mb-4">
        <select v-model="param.filter_type"
                class="border border-gray-200 p-2 w-1/4">
          <option :value="null"
                  disabled
                  selected>
            Выберите тип фильтра
          </option>
          <option v-for="filterType in filterTypes"
                  :value="filterType.value">
            {{ filterType.title }}
          </option>
        </select>
      </div>
      <div class="mb-4">
        <a href="#"
           @click.prevent="updateParam"
           class="inline-block py-2 px-3 bg-indigo-600 border border-indigo-700 text-white">
          Обновить
        </a>
      </div>
    </div>
  </div>
</template>

<style scoped>

</style>
