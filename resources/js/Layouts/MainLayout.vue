<script setup
        lang="ts">

import { Link } from '@inertiajs/vue3';
</script>

<template>
  <v-app>
    <v-layout>
      <v-app-bar color="primary">
        <v-toolbar-title>
          <Link :href="route('client.categories.index')">
            Market
          </Link>
        </v-toolbar-title>

        <Link :href="route('client.carts.index')"
              class="ma-4">
          <v-badge location="top right"
                   :content="$page.props.auth.user.carts_total_sum">
            <v-icon icon="mdi-cart"></v-icon>
          </v-badge>
        </Link>
      </v-app-bar>

      <v-main class="d-flex">
        <slot/>
      </v-main>
    </v-layout>
  </v-app>
</template>

<style scoped>

</style>
