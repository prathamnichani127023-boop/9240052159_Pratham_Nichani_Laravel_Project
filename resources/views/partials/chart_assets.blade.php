{{-- Include once per page that has <canvas data-chart>: pushes Chart.js + helper to the layout --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/charts.js') }}"></script>
@endpush
