<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Daftar Logbook</title>
    <style>
        body {
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 4px;
            text-align: center;
            /* Center content horizontally */
            vertical-align: middle;
            /* Center content vertically */


        }

        img {
            max-width: 80px;
            max-height: 80px;
            display: block;
            margin: 0 auto;
        }
    </style>
</head>

<body>
    <h2>Daftar Logbook</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Waktu Mulai</th>
                <th>Waktu Selesai</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($logbooks as $logbook)
                <tr>
                    <td>{{ $logbook->uuid }}</td>
                    <td>{{ $logbook->user->name }}</td>
                    <td>{{ $logbook->deskripsi }}</td>
                    <td>{{ $logbook->status }}</td>
                    <td>{{ $logbook->waktu_mulai }}</td>
                    <td>{{ $logbook->waktu_selesai }}</td>
                    <td>
                        @if ($logbook->foto)
                            <img src="{{ public_path('storage/' . $logbook->foto) }}" alt="Foto">
                        @endif
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
