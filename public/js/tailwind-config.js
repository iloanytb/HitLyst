/* Configuration Tailwind (doit être chargée après le CDN Tailwind) */
tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      fontFamily: { sans: ['Inter', 'sans-serif'] },
      colors: {
        hitlyst: {
          bg: '#0b0f19', surface: '#131a2b', card: '#161e31',
          cardHover: '#1a2338', border: '#222d47',
          blue: '#3b82f6', magenta: '#ec4899', coral: '#f97316',
          spotify: '#1db954', muted: '#94a3b8', subtle: '#64748b'
        }
      }
    }
  }
}
