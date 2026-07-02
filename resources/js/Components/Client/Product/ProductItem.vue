<script setup
        lang="ts">
import StoreOrUpdateCart from '@/Components/Cart/StoreOrUpdateCart.vue';
import { Link } from '@inertiajs/vue3';

const { product } = defineProps<{
  product: {}
}>();
</script>

<template>
  <v-col cols="4">
    <v-card
        max-width="344"
    >
      <v-img
          :src="product.preview_image_url"
          class="align-end"
          gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)"
          height="200px"
          cover
      >
        <Link :href="route('client.products.show', product.id)">
          <v-card-title class="text-white"
                        v-text="product.title">
          </v-card-title>
        </Link>
      </v-img>
      <v-card-text>
        <div class="flex items-center justify-between">
          <p :class="[product.old_price ? 'text-red-700' : '', 'mr-2']">
            {{ product.price }} ₽
          </p>
          <p v-if="product.old_price"
             class="line-through">
            {{ product.old_price }} ₽
          </p>
        </div>
      </v-card-text>

      <v-card-actions>
        <StoreOrUpdateCart :product="product"/>
      </v-card-actions>
    </v-card>
  </v-col>
</template>

<style scoped>

</style>
