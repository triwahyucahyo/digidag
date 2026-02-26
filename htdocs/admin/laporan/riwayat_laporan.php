<?php 
session_start();
include "../conn/conn.php";

if (!isset($_SESSION['id_staff'])) {
    echo "<div class='alert alert-danger'>Session login tidak ditemukan</div>";
    exit;
}

function tgl_indo($tanggal){
    $bulan = array (
        1 => 'Januari','Februari','Maret','April','Mei','Juni',
        'Juli','Agustus','September','Oktober','November','Desember'
    );
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}

$id_staff = $_SESSION['id_staff'];

/* =========================
   BAGIAN SEARCH
========================= */

$keyword = "";

if (isset($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
}

$query = mysqli_query($conn, "
    SELECT a.*, b.judul 
    FROM laporan_kegiatan as a 
    JOIN jenis_laporan as b 
    ON b.id_jenis_laporan = a.id_jenis_laporan 
    WHERE a.created_by = '$id_staff'
    AND (
        a.judul_laporan LIKE '%$keyword%' OR
        a.lokasi LIKE '%$keyword%' OR
        b.judul LIKE '%$keyword%'
    )
");

if (!$query) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Laporan</div>
</div>

<h6 class="mb-0 text-uppercase">Laporan Saya</h6>
<hr />

<!-- FORM SEARCH -->
<form method="GET" class="mb-3">
    <div style="display:flex; gap:10px;">
        <input type="text" 
               name="keyword" 
               class="form-control"
               placeholder="Cari judul, jenis, atau lokasi..."
               value="<?= htmlspecialchars($keyword); ?>">
        <button type="submit" class="btn btn-primary">
            Search
        </button>
        <a href="" class="btn btn-secondary">Reset</a>
    </div>
</form>

<div class="card">
<div class="card-body">
<div class="table-responsive">

<table class="table table-striped table-bordered">
<thead>
<tr>
    <th width="5%"><center>No</center></th>
    <th><center>Judul Laporan</center></th>
    <th width="20%"><center>Jenis Laporan</center></th>
    <th width="10%"><center>Lokasi</center></th>
    <th><center>Tanggal</center></th>
    <th><center>Status</center></th>
    <th><center>Action</center></th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

if (mysqli_num_rows($query) > 0) {

    while ($data = mysqli_fetch_assoc($query)) {
?>

<tr>
    <td><center><?= $no++; ?></center></td>

    <td><center><b><?= ucwords($data['judul_laporan']); ?></b></center></td>

    <td><center><?= ucfirst($data['judul']); ?></center></td>

    <td><?= ucwords($data['lokasi']); ?></td>

    <td><center><?= tgl_indo(date('Y-m-d', strtotime($data['tgl']))); ?></center></td>

    <td>
        <center>
            <span class="badge <?= ($data['status']=="DITERIMA") ? 'bg-success' : 'bg-danger'; ?>">
                <?= $data['status']; ?>
            </span>
        </center>
    </td>

    <td>
        <?php if ($data['status']=="DITERIMA") { ?>

            <a href="laporan/export_pdf.php?id=<?= $data['id_laporan']; ?>" 
               class="btn btn-sm btn-danger" target="_blank">
               <i class="bx bx-printer"></i> PDF
            </a>

        <?php } else { ?>

            <a href="index.php?page=edit_laporan&id=<?= $data['id_laporan']; ?>">
                <i class="bx bxs-pencil"></i> Edit
            </a> |

            <a href="index.php?page=delete_laporan&id=<?= $data['id_laporan']; ?>" 
               style="color:red"
               onclick="return confirm('Delete This Laporan ?')">
               <i class="bx bxs-trash"></i> Hapus
            </a>

        <?php } ?>
    </td>

</tr>

<?php
    }

} else {
    echo "<tr><td colspan='7' class='text-center'>Data tidak ditemukan</td></tr>";
}
?>

</tbody>
</table>

</div>
</div>
</div>