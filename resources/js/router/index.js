import { createRouter, createWebHistory } from 'vue-router';
import Checkout from '@/Pages/Purchase/Checkout.vue'; // Import your Checkout.vue component

const routes = [
  {
    path: '/checkout', // Path to navigate to this page
    name: 'Checkout', // Route name for navigation
    component: Checkout, // Component to render
  },
  // Other routes...
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;


