<script setup
        lang="ts">

import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import { nextTick, ref, useTemplateRef, watch } from 'vue';
import axios from 'axios';

defineOptions({
  layout: AdminLayout,
});

const { categories, productGroups, params, product } = defineProps<{
  categories: [],
  productGroups: [],
  params: [],
  product: {}
}>();

let entries = ref({
  product,
  images: [],
  params: product.params,
});
let paramOption = {
  paramObj: {},
};
let success = ref(false);
let image_input = useTemplateRef('image_input');

function storeProduct() {
  entries.value.product.parent_id = product.id;

  axios.post(route('admin.products.store'), entries.value, {
    headers: {
      'Content-Type': 'multipart/form-data',
    },
  })
      .then(res => {
        image_input.value.value = null;
        product.images = res.data.images;

        nextTick(() => {
          success.value = true;
        });
      });
}

function setImages(e) {
  entries.value.images = e.target.files;
}

function setParam() {
  entries.value.params.push({
    id: paramOption.paramObj.id,
    title: paramOption.paramObj.title,
    value: paramOption.value,
  });
}

function removeParam(removeParam) {
  entries.value.params = entries.value.params.filter(item => item != removeParam);
}

watch(() => entries, (newValue, oldValue) => {
  success.value = false;
}, { deep: true });
</script>

<template>
  <div class="mb-4">
    <Link :href="route('admin.products.index')"
          class="inline-block py-2 px-3 bg-sky-600 border border-sky-700">
      Назад
    </Link>
  </div>
  <div class="p-4 bg-green-100"
       v-if="success">
    Успешно!
  </div>
  <div class="mb-4">
    <input type="text"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Заголовок"
           v-model="entries.product.title"
    >
  </div>
  <div class="mb-4">
    <input type="text"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Артикул"
           v-model="entries.product.article"
    >
  </div>
  <div class="mb-4">
    <textarea type="text"
              class="border border-gray-200 p-2 w-1/4"
              placeholder="Описание"
              v-model="entries.product.description"
    ></textarea>
  </div>
  <div class="mb-4">
    <textarea type="text"
              class="border border-gray-200 p-2 w-1/4"
              placeholder="Контент"
              v-model="entries.product.content"
    ></textarea>
  </div>
  <div class="mb-4">
    <input type="number"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Цена"
           v-model="entries.product.price"
    >
  </div>
  <div class="mb-4">
    <input type="number"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Старая цена"
           v-model="entries.product.old_price"
    >
  </div>
  <div class="mb-4">
    <input type="number"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Кол-во на складе"
           v-model="entries.product.qty"
    >
  </div>
  <div class="mb-4">
    <select v-model="entries.product.category_id"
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
  </div>
  <div class="mb-4">
    <select v-model="entries.product.product_group_id"
            class="w-1/4">
      <option :value="null"
              disabled
              selected>
        Выберите группу продуктов
      </option>
      <option v-for="productGroup in productGroups"
              :key="productGroup.id"
              :value="productGroup.id">
        {{ productGroup.title }}
      </option>
    </select>
  </div>
  <div class="mb-4">
    <input ref="image_input"
           type="file"
           multiple
           class="border border-gray-200 p-2 w-1/4"
           @change="setImages"
    >
  </div>
  <div class="mb-4 flex">
    <div class="mr-2">
      <select
          v-model="paramOption.paramObj"
          class="">
        <option :value="{}"
                disabled
                selected>
          Выберите характеристику
        </option>
        <option v-for="param in params"
                :key="param.id"
                :value="param">
          {{ param.title }}
        </option>
      </select>
    </div>
    <div class="mr-2">
      <input v-model="paramOption.value"
             type="text"
             class="border border-gray-200 p-2"
             placeholder="Значение">
    </div>
    <div class="">
      <a @click.prevent="setParam"
         href="#"
         class="inline-block border border-gray-200 p-2"
      >+
      </a>
    </div>
  </div>
  <div class="mb-4"
       v-if="entries.params">
    <div class="flex items-center mb-2"
         v-for="paramEntries in entries.params">
      <span class="mr-2">
        {{ paramEntries.title }} - {{ paramEntries.value }}
      </span>
      <button @click="removeParam(paramEntries)"
              type="button">
        Удалить
      </button>
    </div>
  </div>
  <div class="mb-4">
    <a href="#"
       class="inline-block py-2 px-3 bg-indigo-600 border border-indigo-700"
       @click.prevent="storeProduct()"
    >
      Создать
    </a>
  </div>
</template>

<style scoped>

</style>
