<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Materi PHP - Kelompok 5</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    pre {
        background: #212529;
        color: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        overflow-x: auto;
    }

    .section-title {
        font-weight: 700;
    }
    </style>
</head>

<body class="bg-light">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">Kelompok 5</a>
        </div>
    </nav>

    <!-- KONTEN -->
    <div class="container my-5">

        <div class="text-center mb-5">
            <h1 class="fw-bold">Penanganan Error & Efisiensi Kode PHP</h1>
            <p class="text-muted">Pembahasan lengkap dari Kelompok 5</p>
        </div>

        <!-- Bagian 1 -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white section-title">
                1. Jenis-Jenis Error dalam PHP
            </div>
            <div class="card-body">
                <ul>
                    <li><b>Notice</b> – Error ringan, tidak menghentikan script.</li>
                    <li><b>Warning</b> – Error cukup serius, script tetap berjalan.</li>
                    <li><b>Fatal Error</b> – Error berat yang menghentikan program.</li>
                </ul>
            </div>
        </div>

        <!-- Bagian 2 -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white section-title">
                2. Penanganan Error dengan <code>die()</code> & <code>set_error_handler()</code>
            </div>
            <div class="card-body">
                <p><b>Contoh <code>die()</code>:</b></p>
                <pre><code>$file = fopen("data.txt", "r") or die("File tidak ditemukan!");</code></pre>

                <p><b>Contoh <code>set_error_handler()</code>:</b></p>
                <pre><code>function customError($errno, $errstr) {
    echo "Terjadi error: [$errno] $errstr";
}
set_error_handler("customError");

echo $test; 
</code></pre>
            </div>
        </div>

        <!-- Bagian 3 -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white section-title">
                3. Penggunaan <code>try...catch</code>
            </div>
            <div class="card-body">
                <pre><code>try {
    if (!file_exists("abc.txt")) {
        throw new Exception("File tidak ditemukan!");
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
</code></pre>
            </div>
        </div>

        <!-- Bagian 4 -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white section-title">
                4. Optimasi Performa Kode PHP
            </div>
            <div class="card-body">
                <ul>
                    <li>Gunakan <b>switch</b> daripada if bertingkat.</li>
                    <li>Hindari perhitungan berulang.</li>
                    <li>Gunakan fungsi bawaan PHP untuk performa optimal.</li>
                </ul>

                <h5 class="mt-3 fw-semibold">Perbandingan Kode</h5>

                <p><b>Tidak Efisien:</b></p>
                <pre><code>if ($x == 1) { ... }
else if ($x == 2) { ... }
else if ($x == 3) { ... }</code></pre>

                <p><b>Efisien:</b></p>
                <pre><code>switch ($x) {
    case 1: ...
    case 2: ...
    case 3: ...
}</code></pre>
            </div>
        </div>

        <!-- Bagian 5 -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white section-title">
                5. Tabel Jenis Error & Contoh
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Jenis Error</th>
                            <th>Penjelasan</th>
                            <th>Contoh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Notice</td>
                            <td>Variabel tidak ditemukan</td>
                            <td><code>echo $a;</code></td>
                        </tr>
                        <tr>
                            <td>Warning</td>
                            <td>File tidak ditemukan</td>
                            <td><code>include('abc.php');</code></td>
                        </tr>
                        <tr>
                            <td>Fatal Error</td>
                            <td>Fungsi tidak ada</td>
                            <td><code>fungsiTidakAda();</code></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bagian 6 -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white section-title">
                6. Contoh Program Penanganan Error
            </div>
            <div class="card-body">
                <pre><code>try {
    $file = "data.txt";

    if (!file_exists($file)) {
        throw new Exception("File $file tidak ditemukan!");
    }

    echo file_get_contents($file);

} catch (Exception $e) {
    echo "Terjadi error: " . $e->getMessage();
}
</code></pre>
            </div>
        </div>

        <!-- Tombol Kembali -->
        <div class="text-center mt-4">
            <a href="../index.php" class="btn btn-primary btn-lg">← Kembali ke Beranda</a>
        </div>

    </div>

    <!-- FOOTER -->
    <footer class="text-center py-3 bg-dark text-white mt-5">
        &copy; 2025 Kelompok 5 — Materi PHP
    </footer>

</body>

</html>