<!DOCTYPE html>
<html>
<head>
    <title>Smart Garage Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container py-4">
    <h2 class="fw-bold text-center mb-4">SMART GARAGE DASHBOARD</h2>

    <!-- SUHU & BUZZER -->
    <div class="row text-center">
        <div class="col-6">
            <div class="p-3 bg-primary text-white rounded">
                <h5>Suhu Saat Ini</h5>
                <h1>{{ $suhu }}°C</h1>
            </div>
        </div>

        <div class="col-6">
            <div class="p-3 {{ $buzzer == 'MENYALA' ? 'bg-danger' : 'bg-secondary' }} text-white rounded">
                <h5>Status Buzzer</h5>
                <h3>{{ $buzzer }}</h3>
            </div>
        </div>
    </div>

    <!-- KONTROL GARASI -->
    <div class="mt-4">
        <h5>KONTROL PINTU GARASI</h5>
        <form method="POST" action="/garasi/buka">
            @csrf
            <button class="btn btn-success">BUKA GARASI</button>
        </form>

        <form method="POST" action="/garasi/tutup" class="mt-2">
            @csrf
            <button class="btn btn-dark">TUTUP GARASI</button>
        </form>
    </div>

    <!-- STATUS GARASI -->
    <div class="mt-4 p-4 bg-white shadow rounded text-center">
        <h4>
            {{ $servo == 90 ? 'GARASI TERBUKA' : 'GARASI TERTUTUP' }}
        </h4>
    </div>

</div>

</body>
</html>
