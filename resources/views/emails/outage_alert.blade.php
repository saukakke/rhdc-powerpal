<!DOCTYPE html>
<html>
<head>
    <title>PowerPal Alert</title>
</head>
<body>
    <h1>New Outage in {{ $outage->area }}</h1>
    <p>A new power outage has been reported:</p>
    <ul>
        <li><strong>Started:</strong> {{ $outage->start_time->format('Y-m-d H:i:s') }}</li>
        @if($outage->duration_estimate)
            <li><strong>Estimated Duration:</strong> {{ $outage->duration_estimate }}</li>
        @endif
        @if($outage->note)
            <li><strong>Note:</strong> {{ $outage->note }}</li>
        @endif
    </ul>
    <p>View the dashboard for more details: <a href="{{ url('/dashboard') }}">PowerPal Dashboard</a></p>
    <p>Thanks,<br>PowerPal Team</p>
</body>
</html>