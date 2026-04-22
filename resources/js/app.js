import "./bootstrap";
// index.js
import 'preline'
import ApexCharts from 'apexcharts'

// Theme persistence for wire:navigate
document.addEventListener('livewire:navigated', () => {
    const theme = localStorage.getItem('hs_theme') || 'auto';

    if (theme === 'dark' || (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }

    if (typeof HSStaticMethods !== 'undefined') {
        HSStaticMethods.autoInit();
    }
});

