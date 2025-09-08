<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna Keren</title>
    
    @vite(['resources/js/app.js'])
</head>
<body>

    <div class="profile-card">
        <h1>Profil Pengguna</h1>

        <p><strong>Nama:</strong> {{ $nama_pengguna }}</p>
        <p><strong>Pekerjaan:</strong> {{ $pekerjaan_pengguna }}</p>

        <p><strong>Keahlian:</strong></p>
        <ul>
            @foreach ($skills_pengguna as $skill)
                <li>{{ $skill }}</li>
            @endforeach
        </ul>

        <div class="button-container">
            <button id="skillHighlightButton">Sorot Keahlian</button>
        </div>
    </div>

</body>
</html>