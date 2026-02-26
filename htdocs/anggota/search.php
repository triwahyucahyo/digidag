<?php
include "../conn/conn.php";

$keyword = "";

if (isset($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
}
?>

<h4>Hasil Pencarian untuk: <b><?= htmlspecialchars($keyword); ?></b></h4>
<hr>

<?php

if ($keyword != "") {

    $query = mysqli_query($conn, "
        SELECT a.*, b.judul as jenis_laporan
        FROM laporan_kegiatan as a
        JOIN jenis_laporan as b 
        ON b.id_jenis_laporan = a.id_jenis_laporan
        WHERE a.status='DITERIMA'
        AND (
            a.judul_laporan LIKE '%$keyword%' OR
            a.lokasi LIKE '%$keyword%' OR
            b.judul LIKE '%$keyword%'
        )
        ORDER BY a.tgl DESC
    ");

    if (mysqli_num_rows($query) > 0) {

        while ($data = mysqli_fetch_array($query)) {
?>

            <div class="card mb-3">
                <div class="card-body">

                <h5>
    <a href="index.php?page=detail_laporan&id=<?= $data['id_laporan']; ?>">
        <?= $data['judul_laporan']; ?>
    </a>
</h5>

                    <p>
                        <b>Jenis Laporan:</b> <?= ucfirst($data['jenis_laporan']); ?><br>
                        <b>Lokasi:</b> <?= ucwords($data['lokasi']); ?>
                    </p>

                    <small>
                        <?= date('d F Y', strtotime($data['tgl'])); ?>
                    </small>

                </div>
            </div>

<?php
        }

    } else {
        echo "<div class='alert alert-warning'>Data tidak ditemukan</div>";
    }

} else {
    echo "<div class='alert alert-danger'>Masukkan keyword pencarian</div>";
}
?>