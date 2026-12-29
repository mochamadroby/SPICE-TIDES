export default {
    content: ['./resources/**/*.blade.php', './resources/**/*.js'],
    theme: {
        extend: {
            colors: {
                ocean: { DEFAULT: '#152C3A', 700: '#203A4D' },
                sand: { DEFAULT: '#F4EEE1', 600: '#D8C096' },
                brass: { DEFAULT: '#C9A13A', 300: '#D9B85A' },
                terra: '#8B3224',
                biolum: '#D9B85A',
            },
            fontFamily: { display: ['Cinzel', 'serif'], body: ['"Sorts Mill Goudy"', 'serif'] },
        },
    },
};
