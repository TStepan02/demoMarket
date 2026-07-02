<script setup
        lang="ts"
        xmlns="http://www.w3.org/1999/html">

import Breadcrumb from '@/Components/Client/Category/Breadcrumb.vue';
import ProductItem from '@/Components/Client/Product/ProductItem.vue';
import MainLayout from '@/Layouts/MainLayout.vue';
import { Link } from '@inertiajs/vue3';
import axios from 'axios';
import { ref } from 'vue';

defineOptions({
  layout: MainLayout,
});

const { products, breadcrumbs, category, params, categoryChildren } = defineProps<{
  products: [],
  breadcrumbs: [],
  category: {},
  params: [],
  categoryChildren: [],
}>();

let filters = {
  integer: {
    from: {},
    to: {},
  },
  select: {},
  checkbox: {},
};
let productsData = ref(products);

function setFilter(param, value) {
  if (filters.checkbox[param.id]) {
    toggleItem(filters.checkbox[param.id], value);
    return;
  }

  filters.checkbox[param.id] = [];
  filters.checkbox[param.id].push(value);
}

function toggleItem(arr, value) {
  let index = arr.indexOf(value);

  index === -1 ? arr.push(value) : arr.splice(index, 1);
}

function getProducts() {
  clear(filters.integer.from);
  clear(filters.integer.to);

  axios.get(route('client.categories.products.index', category.id), {
    params: filters,
  })
      .then(res => {
        productsData.value = res.data;
      });
}

function clear(obj) {
  Object.keys(obj).forEach(key => {
    if (!obj[key]) {
      delete obj[key];
    }
  });
}
</script>

<template>
  <aside class="w-1/4 bg-primary-darken-1 min-h-screen">
    <nav class="p-4">
      <div>
        <div class="mb-8">
          <div>
            <h3 class="text-white mb-2">
              Категории
            </h3>
          </div>
          <div>
            <div v-if="breadcrumbs.length > 0">
              <Link v-for="breadcrumb in breadcrumbs"
                    :href="route('client.categories.products.index', breadcrumb.id)"
                    class="text-gray-200 block py-4 border-b border-gray-600 text-sm"
              >
                {{ breadcrumb.title }}
              </Link>
            </div>
            <div v-if="categoryChildren.length > 0">
              <Link v-for="categoryChild in categoryChildren"
                    :href="route('client.categories.products.index', categoryChild.id)"
                    class="text-gray-200 block py-4 border-b border-gray-600  text-sm"
              >
                {{ categoryChild.title }}
              </Link>
            </div>
          </div>
        </div>
        <template v-for="param in params">
          <div v-if="param.filter_type === 3"
               class="mb-4 pb-4 border-b border-gray-600">
            <div>
              <h3 class="text-white mb-2">
                {{ param.title }}
              </h3>
            </div>
            <div>
              <div v-for="value in param.param_values"
                   class="mb-2 flex items-center">
                <input @change="setFilter(param, value)"
                       class="mr-2 cursor-pointer"
                       type="checkbox"
                       :value="value"
                       :id="value">
                <label v-if="param.label === 'color'"
                       :style="`background: ${value}; width: 32px; height: 16px;`"
                       class="block text-sm text-gray-300 cursor-pointer"
                       :for="value">
                </label>
                <label v-if="param.label !== 'color'"
                       class="text-sm text-gray-300 cursor-pointer"
                       :for="value">
                  {{ value }}
                </label>
              </div>
            </div>
          </div>
          <div v-if="param.filter_type === 1"
               class="mb-4 pb-4 border-b border-gray-600">
            <div>
              <h3 class="text-white mb-2">
                {{ param.title }}
              </h3>
            </div>
            <div>
              <div class="mb-2 flex items-center">
                <input v-model="filters.integer.from[param.id]"
                       type="number"
                       placeholder="От"
                       class="w-1/4 border border-gray-200 p-2 mr-4 text-black">
                <input v-model="filters.integer.to[param.id]"
                       type="number"
                       placeholder="До"
                       class="w-1/4 border border-gray-200 p-2 text-black">
              </div>
            </div>
          </div>
        </template>
        <div>
          <a @click.prevent="getProducts"
             href="#"
             class="block text-center px-3 py-2 text-gray-300 bg-indigo-800 border border-indigo-900">
            Фильтр
          </a>
        </div>
      </div>
    </nav>
  </aside>
  <v-container>
    <Breadcrumb :current="category.title"
                :breadcrumbs="breadcrumbs"/>

    <v-row>
      <ProductItem v-for="product in productsData"
                   :product="product">
      </ProductItem>
    </v-row>
  </v-container>
</template>

<style scoped>

</style>
