/** @type {import('tailwindcss').Config} */
export default {
  content: ['./src/**/*.{astro,html,js,jsx,md,mdx,svelte,ts,tsx,vue}'],
  theme: {
    extend: {
      colors: {
        // La Pambelé Brand Colors
        'pambele-black': '#1A1A1A',      // Deep black - stage elegance
        'pambele-gold': '#D4A853',       // Warm gold - brass, trophies
        'pambele-red': '#C41E3A',        // Boxing red - passion, fight
        'pambele-cream': '#F5F0E6',      // Vintage cream - paper, vinyl
        'pambele-gray': '#2C2C2C',       // Soft black - text
      },
      fontFamily: {
        'display': ['Anton', 'sans-serif'],      // Bold titles
        'heading': ['Bebas Neue', 'sans-serif'], // Headings
        'body': ['Inter', 'sans-serif'],         // Body text
        'serif': ['Lora', 'serif'],              // Accent serif
      },
      fontSize: {
        'display': ['4rem', { lineHeight: '1', fontWeight: '700' }],
        'display-sm': ['2.5rem', { lineHeight: '1.1', fontWeight: '700' }],
      },
      backgroundImage: {
        'grain': "url('/grain.png')",
      },
      animation: {
        'grain': 'grain 8s steps(10) infinite',
      },
      keyframes: {
        grain: {
          '0%, 100%': { transform: 'translate(0, 0)' },
          '10%': { transform: 'translate(-5%, -10%)' },
          '20%': { transform: 'translate(-15%, 5%)' },
          '30%': { transform: 'translate(7%, -25%)' },
          '40%': { transform: 'translate(-5%, 25%)' },
          '50%': { transform: 'translate(-15%, 10%)' },
          '60%': { transform: 'translate(15%, 0%)' },
          '70%': { transform: 'translate(0%, 15%)' },
          '80%': { transform: 'translate(3%, 35%)' },
          '90%': { transform: 'translate(-10%, 10%)' },
        },
      },
    },
  },
  plugins: [],
};
