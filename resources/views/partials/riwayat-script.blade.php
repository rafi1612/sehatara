@push('scripts')
<script src="{{ asset('js/riwayat.js') }}?v={{ filemtime(public_path('js/riwayat.js')) }}"></script>
@endpush
