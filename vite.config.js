import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/dashboard.css',
                'resources/js/app.js',
                'resources/js/dashboard.js',
                'resources/js/plant.js',
                'resources/js/sidebar.js',
                'resources/js/settings.js',
                'resources/js/login-signup.js',
            ],
            refresh: true,
        }),
    ],
    // server: {
    //     host: '0.0.0.0',
    //     port: 3000, // or any port you are using
    //     hmr: {
    //       host: '192.168.2.156', // replace with your local IP address
    //     },
    //   },
});
