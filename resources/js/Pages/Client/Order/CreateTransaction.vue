<script setup
        lang="ts">

import MainLayout from '@/Layouts/MainLayout.vue';
import { Link } from '@inertiajs/vue3';

defineOptions({
  layout: MainLayout,
});

const { order } = defineProps<{ order: {} }>();

</script>

<template>
  <article class="w-3/4 bg-gray-50">
    <template>
      <div class="mb-2"
           v-for="cart in order.carts">
        {{ cart.product_title }} x {{ cart.qty }} - {{ cart.total_sum }} ₽
      </div>
      <div class="">
        <div class="">
          Итого: {{ order.total_sum }} ₽
        </div>
        <div class="">
          <Link :href="route('client.orders.transactions.store', order.id)"
                method="post"
                as="button">
            Оплатить
          </Link>
        </div>
      </div>
    </template>
  </article>
</template>

<style scoped>

</style>
