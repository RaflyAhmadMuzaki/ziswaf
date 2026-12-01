export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#0F5D4A',
                    dark: '#0A3F33',
                },
                accent: {
                    DEFAULT: '#C8963E',
                    hover: '#B58431',
                },
                surface: {
                    DEFAULT: '#F7F5EF',
                    muted: '#F0EDE4',
                    track: '#E5E0D5',
                    border: '#DFDBD0',
                },
                ink: {
                    DEFAULT: '#1F2A27',
                    muted: '#5F6B67',
                },
                danger: {
                    DEFAULT: '#B3372F',
                    soft: '#FDECEC',
                    ink: '#992A23',
                },
                privacy: {
                    DEFAULT: '#2C6E9B',
                    soft: '#EBF3F9',
                    ink: '#21557A',
                },
                success: {
                    soft: '#E6F4EC',
                    border: '#2E8B57',
                    ink: '#14532D',
                },
                warning: {
                    soft: '#FBF3E0',
                    ink: '#784F0B',
                },
            },
            fontFamily: {
                sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
            },
            borderRadius: {
                btn: '12px',
                card: '16px',
                modal: '24px',
            },
            spacing: {
                18: '4.5rem',
            },
            maxWidth: {
                container: '72rem',
            },
        },
    },
    plugins: [],
};
