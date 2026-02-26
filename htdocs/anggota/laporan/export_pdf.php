<?php
require '../../conn/conn.php';
require '../../vendor/autoload.php'; // pastikan dompdf sudah diinstall

use Dompdf\Dompdf;

$id = $_GET['id'];

$query = mysqli_query($conn, "
    SELECT a.*, b.judul as jenis_laporan
    FROM laporan_kegiatan as a
    JOIN jenis_laporan as b ON b.id_jenis_laporan = a.id_jenis_laporan
    WHERE a.id_laporan = '$id'
");

$data = mysqli_fetch_array($query);

// Nomor surat otomatis
$nomor_surat = "001/LAP/" . date('m') . "/" . date('Y');

$html = '
<style>
body{ font-family: Arial, sans-serif; font-size:12px; }
.kop{text-align:center;}
.garis{border-top:3px solid black; border-bottom:1px solid black; margin-top:5px;}
.judul{text-align:center; font-weight:bold; margin-top:20px;}
.isi{margin-top:20px; text-align:justify;}
</style>

<div class="kop">
    <img src="../../assets/logo_kiri.png" width="70" style="float:left;">
    <img src="../../assets/logo_kanan.png" width="70" style="float:right;">
    <h3>PEMERINTAH DAERAH</h3>
    <h4>DINAS DIGITAL DAN PERDAGANGAN</h4>
    <p>Jl. Contoh Alamat No.123 Kota Anda</p>
</div>

<div class="garis"></div>

<div class="judul">
    LAPORAN KEGIATAN<br>
    Nomor: '.$nomor_surat.'
</div>

<div class="isi">
    <p><b>Judul Laporan :</b> '.$data['judul_laporan'].'</p>
    <p><b>Jenis Laporan :</b> '.$data['jenis_laporan'].'</p>
    <p><b>Lokasi :</b> '.$data['lokasi'].'</p>
    <p><b>Tanggal :</b> '.$data['tgl'].'</p>
    <hr>
    '.$data['isi_laporan'].'
</div>

<br><br>
<div style="text-align:right;">
    <p>Mengetahui,</p>
    <br><br><br>
    <p><b>Nama Pimpinan</b></p>
</div>
';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("Laporan.pdf", array("Attachment"=>1));
?>