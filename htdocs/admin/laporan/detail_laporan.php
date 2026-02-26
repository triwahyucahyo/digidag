<?php 
include "../conn/conn.php";

if (!isset($_GET['id']) || $_GET['id'] == "") {
    echo "<div class='alert alert-danger'>ID tidak ditemukan</div>";
    exit;
}

$id = intval($_GET['id']);

$query = mysqli_query($conn, "
    SELECT a.*, b.judul as jenis_laporan
    FROM laporan_kegiatan as a
    JOIN jenis_laporan as b 
    ON b.id_jenis_laporan = a.id_jenis_laporan
    WHERE a.id_laporan = $id
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan</div>";
    exit;
}
?>

<style>
body{
    margin: 0;
    padding: 0;
    font-family: "Times New Roman", serif;
    color:#000;
}
/* ================= PRINT ================= */
@media print {

    body {
        margin: 0;
    }

    body * { 
        visibility: hidden; 
    }

    .laporan-wrapper, 
    .laporan-wrapper * { 
        visibility: visible; 
    }

    .laporan-wrapper {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
    }

    .btn { 
        display: none !important; 
    }
}
/* ================= UMUM ================= */
body{
    font-family: "Times New Roman", serif;
    color:#000;
}

.laporan-wrapper{
    width: 100%;
    margin: auto;
  padding: 10px 40px;   
    box-sizing: border-box;
}

/* ================= KOP SURAT ================= */
.kop-container{
    position: relative;
    text-align: center;
    padding-bottom: 15px;
    border-bottom: 5px double black;
}

.kop-container img{
    position: absolute;
    left: 0;
    top: 0;
    width: 90px;
}

.kop-text h4{
    margin: 0;
    font-weight: bold;
}

.kop-text h5{
    margin: 0;
    font-weight: bold;
}

.kop-text p{
    margin: 0;
    font-size: 14px;
}

/* ================= JUDUL ================= */
.judul{
    text-align: center;
    margin-top: 30px;
}

.judul h5{
    margin: 0;
    text-decoration: underline;
    font-weight: bold;
}

.nomor{
    text-align: center;
    margin-bottom: 25px;
}

/* ================= TABEL DATA ================= */
.table-data{
    width: 100%;
    margin-top: 10px;
}

.table-data td{
    padding: 5px 0;
    vertical-align: top;
}

.label{
    width: 170px;
}

/* ================= ISI ================= */
.isi{
    margin-top: 20px;
    text-align: justify;
    line-height: 1.8;
}

/* ================= FOTO ================= */
.foto{
    margin-top: 25px;
    text-align: center;
}

.foto img{
    max-width: 500px;
}

/* ================= TTD ================= */
.ttd{
    width: 250px;
    margin-top: 70px;
    float: right;
    text-align: center;
}

</style>

<!-- Tombol Cetak -->
<div style="text-align:right; margin:20px;">
    <button onclick="window.print()" class="btn btn-primary">
        Cetak / Export PDF
    </button>
</div>

<div class="laporan-wrapper">

   <table width="100%" style="border-collapse:collapse;">
    <tr>
        <td width="50" align="center" valign="top">
            <img src="../../assets/images/lampung.png" width="60">
        </td>

        <td align="center">
            <div style="font-family:'Times New Roman', serif;">
                <div style="font-size:18px; font-weight:bold; letter-spacing:1px;">
                    PEMERINTAH PROVINSI LAMPUNG
                </div>

                <div style="font-size:17px; font-weight:bold; margin-top:2px;">
                    DINAS PERINDUSTRIAN DAN PERDAGANGAN
                </div>

                <div style="font-size:14px; margin-top:4px;">
                    Jl. Z.A. Pagar Alam No. 44 Gulak Galik Bandar Lampung
                </div>
            </div>
        </td>
    </tr>
</table>

<div style="border-top:3px solid black; margin-top:10px; margin-bottom:25px;"></div>

   <div style="text-align:center; font-weight:bold; font-size:16px; 
            text-decoration:underline; margin-top:3px;">
    LAPORAN KEGIATAN
</div>

<div style="text-align:center; margin-top:3px; margin-bottom:25px;">
    Nomor : 00<?= $data['id_laporan']; ?>/DISPERINDAG/<?= date('m'); ?>/<?= date('Y'); ?>
</div>
    <!-- DATA -->
    <table class="table-data">
        <tr>
            <td class="label"><b>Jenis Laporan</b></td>
            <td width="10">:</td>
            <td><?= $data['jenis_laporan']; ?></td>
        </tr>
        <tr>
            <td class="label"><b>Judul</b></td>
            <td>:</td>
            <td><?= strtoupper($data['judul_laporan']); ?></td>
        </tr>
        <tr>
            <td class="label"><b>Lokasi</b></td>
            <td>:</td>
            <td><?= strtoupper($data['lokasi']); ?></td>
        </tr>
        <tr>
            <td class="label"><b>Tanggal</b></td>
            <td>:</td>
            <td><?= date('d F Y', strtotime($data['tgl'])); ?></td>
        </tr>
    </table>

    <!-- ISI -->
    <div class="isi">
        <?= nl2br($data['isi']); ?>
    </div>

    <!-- FOTO -->
  <!-- FOTO -->
<div class="foto">
    
     <div style="text-align:center; font-weight:bold; font-size:16px; 
            text-decoration:underline; margin-top:3px;">
    Dokumentasi Kegiatan
</div>
<?php
    
$id_laporan = $data['id_laporan'];

$query_foto = mysqli_query($conn, "
    SELECT * FROM foto_kegiatan 
    WHERE id_laporan = $id_laporan
");

while ($foto = mysqli_fetch_assoc($query_foto)) {
    echo '<img src="../../file/'.$foto['foto'].'" 
            width="150" 
            height="120" 
            class="border rounded" 
            style="margin:5px;">';
}
?>
</div>

    <!-- TTD -->
    <div class="ttd">
        Bandar Lampung, <?= date('d F Y'); ?>
        <br><br><br><br>
        <b><?= $_SESSION['nama']; ?></b>
    </div>

</div>