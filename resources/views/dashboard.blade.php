@extends('layouts.app')

@section('content')
    <h1 class="display-5 mb-4">PowerPal Dashboard - Abuja Outages</h1>

    <div class="row">
        <div class="col-md-6 mb-4">
            <h2 class="h4 mb-3">Recent Reports</h2>
            @if($reports->isEmpty())
                <p class="text-muted">No recent outages reported.</p>
            @else
                <ul class="list-group" id="reports-list">
                    @foreach($reports as $r)
                        <li class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#reportDetailsModal"
                            data-area="{{ $r->area }}" data-start-time="{{ $r->start_time->format('Y-m-d H:i:s') }}"
                            data-duration="{{ $r->duration_estimate }}" data-note="{{ $r->note }}">
                            <strong>Area:</strong> {{ $r->area }} <small class="text-muted">(Clicked to view details)</small>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="col-md-6 mb-4">
            <h2 class="h4 mb-3">Outage Map</h2>
            <div id="map" style="height: 500px; width: 100%; border: 1px solid #ddd;"></div>
        </div>
    </div>

    <!-- Report Details Modal -->
    <div class="modal fade" id="reportDetailsModal" tabindex="-1" aria-labelledby="reportDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reportDetailsModalLabel">Outage Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Area:</strong> <span id="modal-area"></span></p>
                    <p><strong>Started:</strong> <span id="modal-start-time"></span></p>
                    <p><strong>Est. Duration:</strong> <span id="modal-duration"></span></p>
                    <p><strong>Note:</strong> <span id="modal-note"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Leaflet Map Setup (unchanged)
        var map = L.map('map').setView([9.0765, 7.3986], 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const areaCoords = {
            'Garki': [9.0333, 7.4833],
            'Maitama': [9.0833, 7.5167],
            // Add more...
        };

        const reports = @json($reports);
        reports.forEach(r => {
            const pos = areaCoords[r.area] || [9.0765, 7.3986];
            L.marker(pos).addTo(map)
                .bindPopup(`<strong>${r.area}</strong><br>Started: ${r.start_time}<br>Note: ${r.note || ''}`);
        });

        // Realtime with Echo (unchanged, but append clickable list item)
        window.Echo.channel('outages')
            .listen('OutageReported', (e) => {
                const report = e.outage;
                document.querySelector('#reports-list').insertAdjacentHTML('afterbegin', `
                    <li class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#reportDetailsModal"
                        data-area="${report.area}" data-start-time="${report.start_time}"
                        data-duration="${report.duration_estimate || ''}" data-note="${report.note || ''}">
                        <strong>Area:</strong> ${report.area} <small class="text-muted">(Clicked to view details)</small>
                    </li>
                `);
                // Add marker (unchanged)
                const pos = areaCoords[report.area] || [9.0765, 7.3986];
                L.marker(pos).addTo(map).bindPopup(`<strong>${report.area}</strong><br>Started: ${report.start_time}<br>Note: ${report.note || ''}`);
            });

        // Populate modal on show
        const reportModal = document.getElementById('reportDetailsModal');
        reportModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            document.getElementById('modal-area').textContent = button.getAttribute('data-area');
            document.getElementById('modal-start-time').textContent = button.getAttribute('data-start-time');
            document.getElementById('modal-duration').textContent = button.getAttribute('data-duration') || 'Not provided';
            document.getElementById('modal-note').textContent = button.getAttribute('data-note') || 'Not provided';
        });
    </script>
@endsection