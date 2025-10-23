<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Logbook PDF</title>
</head>

<body>
    <h1>Logbook #{{ $logbook->uuid }}</h1>
    <p><strong>Deskripsi:</strong> {{ $logbook->deskripsi }}</p>
    <p><strong>Status:</strong> {{ $logbook->status }}</p>
    <p><strong>Waktu Mulai:</strong> {{ $logbook->waktu_mulai }}</p>
    <p><strong>Waktu Selesai:</strong> {{ $logbook->waktu_selesai }}</p>
    @if ($logbook->foto)
        <p><strong>Foto:</strong></p>
        <img src="{{ public_path('storage/' . $logbook->foto) }}" alt="Foto Logbook" width="200">
    @endif
    <!-- Add more fields as needed -->
</body>

</html>
