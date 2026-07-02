<script setup
        lang="ts">

import { usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { ref } from 'vue';

const { product } = defineProps<{
  product: {},
}>();

let cart = ref({
  qty: product.cart?.qty ?? 1,
  product_id: product.id,
});

const page = usePage();

function updateCart() {
  axios.patch(route('client.carts.update', product.cart.id), cart.value)
      .then(res => {
        page.props.auth.user.carts_total_sum = res.data.carts_total_sum;
      });
}

function storeCart() {
  axios.post(route('client.carts.store', cart.value))
      .then(res => {
        product.cart = res.data.id;
        page.props.auth.user.carts_total_sum = res.data.carts_total_sum;
      });
}
</script>

<template>
  <div class="">
    <div class="inline-flex">
      <div class=""
           v-if="!product.cart?.qty">
        <a href="#"
           class="p-3"
           @click.prevent="storeCart()"
        >
          Купить
        </a>
      </div>
    </div>
    <div class=""
         v-if="product.cart?.qty">
      <a class=""
         href="#"
         @click.prevent="cart.qty > 1 ? cart.qty-- : null; updateCart()"
      >
        -
      </a>
      <input type="number"
             min="1"
             v-model="cart.qty"
      >
      <a class=""
         href="#"
         @click.prevent="cart.qty++; updateCart()"
      >
        +
      </a>
    </div>
  </div>
</template>

<style scoped>

</style>
