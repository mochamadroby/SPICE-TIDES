export default {
    content: ['./resources/**/*.blade.php', './resources/**/*.js'],
    theme: {
        extend: {
            colors: {
                ocean: { DEFAULT: '#0A1F33', 700: '#102A43' },
                sand: { DEFAULT: '#F5E6C8', 600: '#D9C3A3' },
                brass: { DEFAULT: '#D4AF37', 300: '#E6C875' },
                terra: '#8B2E1D',
                biolum: '#2DD4BF',
            },
            fontFamily: { display: ['Cinzel', 'serif'], body: ['"Plus Jakarta Sans"', 'sans-serif'] },
        },
    },
};
