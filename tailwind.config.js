module.exports = {
  content: ['./src/**/*.php', './public/**/*.php', './public/assets/js/**/*.js'],
  theme: {
    extend: {
      colors: {
        orange: { DEFAULT: '#F28C28', hover: '#E57D16', ink: '#B4560A', deep: '#9A4A06', tint: '#FDE3C8', wash: '#FFF1E2' },
        teal: { DEFAULT: '#1F6F78', hover: '#E6F1F2', tint: '#E3F0F1', soft: '#DCEDEF' },
        cream: '#FFF8F0',
        ink: { DEFAULT: '#2B2B2B', 2: '#3D3D3D' },
        muted: '#5F5F5F',
        line: { DEFAULT: '#EFE6DB', 2: '#E6DCCF' },
        field: '#D8CEC2',
        sand: '#F3ECE3',
        red: { DEFAULT: '#D64545', ink: '#A82F2F', text: '#C03A3A', tint: '#FCEDED' },
        green: { DEFAULT: '#2E9E5B', ink: '#1D6B3E', tint: '#E3F4EA' },
        grey: { btn: '#E6E1DA', ink: '#857E76' },
        admin: { line: '#E8ECED', head: '#F4F8F8', ink: '#4F5B5E' }
      },
      fontFamily: {
        display: ['Poppins', 'system-ui', 'Segoe UI', 'sans-serif'],
        sans: ['Inter', 'system-ui', 'Segoe UI', 'sans-serif']
      },
      borderRadius: { card: '12px', btn: '8px' },
      boxShadow: {
        card: '0 1px 2px rgba(43,43,43,.06), 0 8px 24px rgba(43,43,43,.07)',
        pop: '0 12px 32px rgba(43,43,43,.16)'
      },
      maxWidth: { wrap: '1200px' }
    }
  },
  plugins: []
};
