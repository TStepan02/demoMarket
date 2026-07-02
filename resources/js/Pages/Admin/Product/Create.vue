<script setup
        lang="ts">

import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ref, useTemplateRef } from 'vue';
import axios from 'axios';

defineOptions({
  layout: AdminLayout,
});

defineProps({
  categories: Array,
  productGroups: Array,
  params: Array,
});

let entries = ref({
  product: {
    category_id: null,
    product_group_id: null,
  },
  images: [],
  params: [],
});

let paramOption = {
  paramObj: {},
};

let image_input = useTemplateRef('image_input');
let errors = ref([]);

function storeProduct() {
  axios.post(route('admin.products.store'), entries.value, {
    headers: {
      'Content-Type': 'multipart/form-data',
    },
  })
      .then(res => {
        entries.value.product = {
          category_id: null,
          product_group_id: null,
        };
        entries.value.params = [];
        entries.value.images = [];

        image_input.value.value = null;
      })
      .catch(e => {
        console.log(e.response.data.errors);
        errors.value = e.response.data.errors;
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
</script>

<template>
  <div class="mb-4">
    <Link :href="route('admin.products.index')"
          class="inline-block py-2 px-3 bg-sky-600 border border-sky-700">
      Назад
    </Link>
  </div>
  <div class="mb-4">
    <input type="text"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Заголовок"
           v-model="entries.product.title"
    >
    <div class="text-red-600"
         v-if="errors['product.title']">
      <ul v-for="error in errors['product.title']">
        <li>
          {{ error }}
        </li>
      </ul>
    </div>
  </div>
  <div class="mb-4">
    <input type="text"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Артикул"
           v-model="entries.product.article"
    >
    <div class="text-red-600"
         v-if="errors['product.article']">
      <ul v-for="error in errors['product.article']">
        <li>
          {{ error }}
        </li>
      </ul>
    </div>
  </div>
  <div class="mb-4">
    <textarea type="text"
              class="border border-gray-200 p-2 w-1/4"
              placeholder="Описание"
              v-model="entries.product.description"
    ></textarea>
    <div class="text-red-600"
         v-if="errors['product.description']">
      <ul v-for="error in errors['product.description']">
        <li>
          {{ error }}
        </li>
      </ul>
    </div>
  </div>
  <div class="mb-4">
    <textarea type="text"
              class="border border-gray-200 p-2 w-1/4"
              placeholder="Контент"
              v-model="entries.product.content"
    ></textarea>
    <div class="text-red-600"
         v-if="errors['product.content']">
      <ul v-for="error in errors['product.content']">
        <li>
          {{ error }}
        </li>
      </ul>
    </div>
  </div>
  <div class="mb-4">
    <input type="number"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Цена"
           v-model="entries.product.price"
    >
    <div class="text-red-600"
         v-if="errors['product.price']">
      <ul v-for="error in errors['product.price']">
        <li>
          {{ error }}
        </li>
      </ul>
    </div>
  </div>
  <div class="mb-4">
    <input type="number"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Старая цена"
           v-model="entries.product.old_price"
    >
    <div class="text-red-600"
         v-if="errors['product.old_price']">
      <ul v-for="error in errors['product.old_price']">
        <li>
          {{ error }}
        </li>
      </ul>
    </div>
  </div>
  <div class="mb-4">
    <input type="number"
           class="border border-gray-200 p-2 w-1/4"
           placeholder="Кол-во на складе"
           v-model="entries.product.qty"
    >
    <div class="text-red-600"
         v-if="errors['product.qty']">
      <ul v-for="error in errors['product.qty']">
        <li>
          {{ error }}
        </li>
      </ul>
    </div>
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
    <div class="text-red-600"
         v-if="errors['product.category_id']">
      <ul v-for="error in errors['product.category_id']">
        <li>
          {{ error }}
        </li>
      </ul>
    </div>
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
    <div class="text-red-600"
         v-if="errors['product.product_group_id']">
      <ul v-for="error in errors['product.product_group_id']">
        <li>
          {{ error }}
        </li>
      </ul>
    </div>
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
      >
        +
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
