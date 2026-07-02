<script setup
        lang="ts">

import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';

defineOptions({
  layout: AdminLayout,
});

const { param } = defineProps<{ param }>();

</script>

<template>
  <div class="">
    <div class="mb-4">
      <Link :href="route('admin.params.index')"
            class="inline-block py-2 px-3 bg-sky-600 border border-sky-700">
        Назад
      </Link>
    </div>
    <div class="">
      <table>
        <tbody>
          <tr>
            <td>
              ID
            </td>
            <td>
              {{ param.id }}
            </td>
          </tr>
          <tr>
            <td>
              Заголовок
            </td>
            <td>
              {{ param.title }}
            </td>
          </tr>
          <tr>
            <td>
              Тип фильтра
            </td>
            <td>
              {{ param.filter_type }}
            </td>
          </tr>
          <tr>
            <td>
              Заголовок тип фильтра
            </td>
            <td>
              {{ param.filter_type_title }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

</template>

<style scoped>

</style>
