<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pegawai</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; background-color: #f4f4f9; color: #333; margin: 20px; }
        .container { max-width: 700px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #444; }
        strong { color: #555; }
        ul { padding-left: 20px; }
        li { margin-bottom: 5px; }
        .info-box { background-color: #e7f3fe; border-left: 6px solid #2196F3; padding: 15px; margin-top: 20px; }
    </style>
</head>
<body>

    <div class="container">
        <h1>Profil Pegawai: {{ $name }}</h1>
        
        <p><strong>Umur:</strong> {{ $my_age }} tahun</p>
        <p><strong>Semester Saat Ini:</strong> {{ $current_semester }}</p>
        <p><strong>Cita-cita:</strong> {{ $future_goal }}</p>

        <hr>

        <h3>Rencana Studi</h3>
        <p><strong>Target Tanggal Wisuda:</strong> {{ $tgl_harus_wisuda }}</p>
        <p><strong>Sisa Waktu Belajar:</strong> {{ $time_to_study_left }} hari lagi</p>
        
        <div class="info-box">
            <strong>Info Semester:</strong> {{ $semester_info }}
        </div>

        <hr>

        <h3>Hobi</h3>
        <ul>
            @foreach ($hobbies as $hobi)
                <li>{{ $hobi }}</li>
            @endforeach
        </ul>
    </div>

</body>
</html>