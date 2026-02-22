<template>
  <ParticlesComponent id="tsparticles" :options="particlesOptions" />
</template>

<script>
import { ParticlesComponent } from "@tsparticles/vue3";

export default {
  components: {
    ParticlesComponent,
  },
  data() {
    return {
      particlesOptions: {
        background: { color: "#000" }, // Background color
        particles: {
          number: { value: 80, density: { enable: true, value_area: 800 } },
          color: { value: "#ffffff" }, // Particle color
          shape: { type: "circle" }, // Shape of particles
          opacity: { value: 0.5 },
          size: { value: 3, random: true },
          move: { enable: true, speed: 1, direction: "none", outModes: "out" },
          links: { enable: true, distance: 120, color: "#ffffff", opacity: 0.5, width: 1 }
        },
        interactivity: {
          events: {
            onHover: { enable: true, mode: "repulse" },
            onClick: { enable: true, mode: "push" }
          },
          modes: {
            repulse: { distance: 100, duration: 0.4 },
            push: { quantity: 4 }
          }
        }
      }
    };
  }
};
</script>

<style scoped>
#tsparticles {
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  z-index: -1;
}
</style>