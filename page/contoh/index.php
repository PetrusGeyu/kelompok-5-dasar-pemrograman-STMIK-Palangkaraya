<?php
// ===============================
// Custom Error Handler
// ===============================
function customError($errno, $errstr) {
    echo "<b>Error:</b> [$errno] $errstr<br>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Contoh Fungsi PHP - Kelompok 5</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    pre {
        background: #212529;
        color: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        overflow-x: auto;
    }
    </style>
</head>

<body class="bg-light">

    <div class="container my-5">

        <h1 class="fw-bold text-center mb-5">Contoh Fungsi PHP Berdasarkan Materi</h1>

        <!-- ================================ -->
        <!-- CARD 1 - DIE() -->
        <!-- ================================ -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">1. Contoh Penggunaan die()</h4>
            </div>
            <div class="card-body">
                <p><b>Kode:</b></p>
                <pre><code>$file = "data.txt";
$handle = @fopen($file, "r") or die("Error: File tidak ditemukan!");</code></pre>

                <p><b>Output:</b></p>
                <div class='p-3 border rounded'>
                    <?php
                    $file = "data.txt"; // file tidak ada -> error
                    @$handle = fopen($file, "r") or print("Error: File <b>$file</b> tidak ditemukan!");
                    ?>
                </div>
            </div>
        </div>

        <!-- ================================ -->
        <!-- CARD 2 - TRY CATCH -->
        <!-- ================================ -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">2. Contoh Try...Catch</h4>
            </div>
            <div class="card-body">
                <p><b>Kode:</b></p>
                <pre><code>try {
    if (!file_exists("abc.txt")) {
        throw new Exception("File tidak ditemukan!");
    }
} catch (Exception $e) {
    echo $e->getMessage();
}</code></pre>

                <p><b>Output:</b></p>
                <div class='p-3 border rounded'>
                    <?php
                    try {
                        if (!file_exists("abc.txt")) {
                            throw new Exception("File <b>abc.txt</b> tidak ditemukan!");
                        }
                        echo file_get_contents("abc.txt");
                    } catch (Exception $e) {
                        echo "Terjadi error: " . $e->getMessage();
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- ================================ -->
        <!-- CARD 3 - set_error_handler() -->
        <!-- ================================ -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">3. Contoh Custom Error Handler</h4>
            </div>
            <div class="card-body">
                <p><b>Kode:</b></p>
                <pre><code>function customError($errno, $errstr) {
    echo "Error: [$errno] $errstr";
}
set_error_handler("customError");

echo $variabel_yang_belum_ada;</code></pre>

                <p><b>Output:</b></p>
                <div class='p-3 border rounded'>
                    <?php
                    set_error_handler("customError");
                    echo $test_variable; // Notice
                    ?>
                </div>
            </div>
        </div>

        <!-- ================================ -->
        <!-- CARD 4 - SWITCH vs IF -->
        <!-- ================================ -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">4. Efisiensi: If Bertingkat vs Switch</h4>
            </div>
            <div class="card-body">
                <p><b>Kode IF:</b></p>
                <pre><code>$x = 2;
if ($x == 1) { ... }
else if ($x == 2) { ... }
else if ($x == 3) { ... }</code></pre>

                <p><b>Kode Switch:</b></p>
                <pre><code>switch ($x) {
    case 1: ...
    case 2: ...
    case 3: ...
}</code></pre>

                <p><b>Output:</b></p>
                <div class='p-3 border rounded'>
                    <?php
                    $x = 2;

                    echo "<b>IF Bertingkat:</b><br>";
                    if ($x == 1) echo "Nilai = 1";
                    else if ($x == 2) echo "Nilai = 2";
                    else if ($x == 3) echo "Nilai = 3";

                    echo "<br><br><b>Switch:</b><br>";
                    switch ($x) {
                        case 1: echo "Nilai = 1"; break;
                        case 2: echo "Nilai = 2"; break;
                        case 3: echo "Nilai = 3"; break;
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Tombol kembali -->
        <div class="text-center mt-4">
            <a href="../index.php" class="btn btn-primary btn-lg">← Kembali ke Halaman Utama</a>
        </div>

    </div>

</body>

</html>