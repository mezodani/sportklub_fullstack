<script>
import Members from './components/Members.vue';
import Purchases from './components/Purchases.vue';

export default {
  components: {
    Members,
    Purchases
  },
  data() {
    return {
      member: true
    }
  }
}
</script>

<template>
  <div class="container">
    <ul class="nav my-2 nav-tabs">
      <li class="nav-item">
        <a class="nav-link" href="#" @click="member = true" :class="member ? 'active' : ''">Members</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#" @click="member = false" :class="!member ? 'active' : ''">Purchases</a>
      </li>
    </ul>
    <div v-if="member">
      <Members />
    </div>
    <div v-if="!member">
      <Purchases />
    </div>
  </div>
</template>

<style>
  
</style>
