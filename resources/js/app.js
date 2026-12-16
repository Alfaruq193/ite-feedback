import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import ChartDataLabels from 'chartjs-plugin-datalabels';

Chart.register(ChartDataLabels);
Chart.defaults.plugins.datalabels.display = false;
Chart.defaults.font.family = "'Instrument Sans', ui-sans-serif, system-ui, sans-serif";
Chart.defaults.color = '#605E5C';

window.Chart = Chart;
window.ChartDataLabels = ChartDataLabels;
window.Alpine = Alpine;

Alpine.start();
