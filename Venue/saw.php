<?php
// Login check (optional)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    if ($_POST['username'] !== 'admin' || $_POST['password'] !== '123') {
        echo "<script>alert('Login gagal!'); window.location.href='input.php';</script>";
        exit;
    }
}

// List venue (statis)
$venues = [
    ["name" => "The House Tour Hotel", "price" => 45000000, "capacity" => 300, "rating" => 4.6],
    ["name" => "GH Universal Hotel", "price" => 50000000, "capacity" => 400, "rating" => 4.7],
    ["name" => "Kytos Hotel", "price" => 35000000, "capacity" => 250, "rating" => 4.3],
    ["name" => "The Trans Luxury Hotel", "price" => 70000000, "capacity" => 500, "rating" => 4.8],
    ["name" => "The 1O1 Bandung Dago", "price" => 30000000, "capacity" => 200, "rating" => 4.4]
];

$filtered = [];
$rekomendasi = [];

if (isset($_POST['submit_kebutuhan'])) {
    $maxHarga = $_POST['max_harga'];
    $minKapasitas = $_POST['min_kapasitas'];

    // Filter venue
    foreach ($venues as $v) {
        if ($v['price'] <= $maxHarga && $v['capacity'] >= $minKapasitas) {
            $filtered[] = $v;
        }
    }

    // Hitung SAW jika ada venue lolos filter
    if (count($filtered) > 0) {
        $bobot = [0.4, 0.3, 0.3]; // Harga, Kapasitas, Rating
        $harga_min = min(array_column($filtered, 'price'));
        $kapasitas_max = max(array_column($filtered, 'capacity'));
        $rating_max = max(array_column($filtered, 'rating'));

        foreach ($filtered as $i => $v) {
            $filtered[$i]['C1'] = $harga_min / $v['price'];
            $filtered[$i]['C2'] = $v['capacity'] / $kapasitas_max;
            $filtered[$i]['C3'] = $v['rating'] / $rating_max;
            $filtered[$i]['score'] =
                $filtered[$i]['C1'] * $bobot[0] +
                $filtered[$i]['C2'] * $bobot[1] +
                $filtered[$i]['C3'] * $bobot[2];
        }

        usort($filtered, fn($a, $b) => $b['score'] <=> $a['score']);
        $rekomendasi = $filtered;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SAW Venue Pernikahan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>List Venue Pernikahan di Bandung</h2>
    <table>
        <tr>
            <th>Nama</th>
            <th>Harga</th>
            <th>Kapasitas</th>
            <th>Rating</th>
        </tr>
        <?php foreach ($venues as $v): ?>
        <tr>
            <td><?= $v['name'] ?></td>
            <td>Rp<?= number_format($v['price'], 0, ',', '.') ?></td>
            <td><?= $v['capacity'] ?> orang</td>
            <td><?= $v['rating'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Masukkan Kebutuhan Anda</h2>
    <form method="post">
        <label>Harga Maksimum (Rp)</label>
        <input type="number" name="max_harga" required>

        <label>Kapasitas Minimum (orang)</label>
        <input type="number" name="min_kapasitas" required>

        <button type="submit" name="submit_kebutuhan">Cari Rekomendasi</button>
    </form>

    <?php if (isset($_POST['submit_kebutuhan'])): ?>
        <h2>Hasil Rekomendasi Berdasarkan SAW</h2>
        <?php if (count($rekomendasi) === 0): ?>
            <p><strong>Semangat Cari Uang Lagi Yaa.</strong></p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Kapasitas</th>
                    <th>Rating</th>
                    <th>Skor SAW</th>
                </tr>
                <?php foreach ($rekomendasi as $r): ?>
                <tr>
                    <td><?= $r['name'] ?></td>
                    <td>Rp<?= number_format($r['price'], 0, ',', '.') ?></td>
                    <td><?= $r['capacity'] ?></td>
                    <td><?= $r['rating'] ?></td>
                    <td><?= round($r['score'], 4) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>
