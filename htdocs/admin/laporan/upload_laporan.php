<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "../conn/conn.php";

$id_laporan = isset($_GET['id']) ? $_GET['id'] : '';

$get_data = mysqli_fetch_array(mysqli_query($conn, 
"SELECT * FROM laporan_kegiatan WHERE id_laporan = '$id_laporan'"));

if (isset($_POST['submit'])) {

    $upload_sukses = false; // ✅ FLAG CEK BERHASIL

    /* =======================
       UPLOAD FOTO
    ======================== */
    if (!empty($_FILES['foto']['name'][0])) {

        foreach ($_FILES['foto']['name'] as $id => $val) {

            if ($_FILES['foto']['error'][$id] === 0) {

                $fileName     = $_FILES['foto']['name'][$id];
                $tempLocation = $_FILES['foto']['tmp_name'][$id];

                $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowed   = ['jpg','jpeg','png','webp'];

                if (in_array($extension, $allowed)) {

                    $alias_foto = time().'_'.$id.'.'.$extension;

                    if (move_uploaded_file($tempLocation, '../file/'.$alias_foto)) {

                        mysqli_query($conn, 
                        "INSERT INTO foto_kegiatan (id_laporan,foto) 
                        VALUES ('$id_laporan','$alias_foto')");

                        $upload_sukses = true; // ✅ JIKA BERHASIL

                    } else {
                        echo "Gagal memindahkan file foto: ".$fileName."<br>";
                    }

                } else {
                    echo "Format foto tidak diizinkan: ".$fileName."<br>";
                }

            } else {
                echo "Error upload foto index ke-".$id."<br>";
            }
        }
    }

    /* =======================
       UPLOAD VIDEO
    ======================== */
    if (!empty($_FILES['video']['name'][0])) {

        foreach ($_FILES['video']['name'] as $id_video => $val_video) {

            if ($_FILES['video']['error'][$id_video] === 0) {

                $fileName_video     = $_FILES['video']['name'][$id_video];
                $tempLocation_video = $_FILES['video']['tmp_name'][$id_video];

                $extension_video = strtolower(pathinfo($fileName_video, PATHINFO_EXTENSION));
                $allowed_video   = ['mp4','mov','avi'];

                if (in_array($extension_video, $allowed_video)) {

                    $alias_video = time().'_video_'.$id_video.'.'.$extension_video;

                    if (move_uploaded_file($tempLocation_video, '../file/'.$alias_video)) {

                        mysqli_query($conn, 
                        "INSERT INTO video_kegiatan (id_laporan,video) 
                        VALUES ('$id_laporan','$alias_video')");

                        $upload_sukses = true; // ✅ JIKA BERHASIL

                    } else {
                        echo "Gagal memindahkan file video: ".$fileName_video."<br>";
                    }

                } else {
                    echo "Format video tidak diizinkan: ".$fileName_video."<br>";
                }
            }
        }
    }

    /* =======================
       CEK HASIL AKHIR
    ======================== */
    if ($upload_sukses) {
        echo "<script>alert('Upload berhasil'); 
        window.location='index.php?page=riwayat_laporan';</script>";
    } else {
        echo "<script>alert('Upload gagal! Pastikan file dipilih dan ukuran tidak terlalu besar.');</script>";
    }
}
?>
<div class="row">
    <div class="col-xl-9 mx-auto">
        <div class="card border-top border-0 border-4 border-warning">
            <div class="card-body">
                <div class="border p-4 rounded">
                    <div class="card-title d-flex align-items-center">
                        <div><i class="bx bxs-user me-1 font-22"></i>
                        </div>
                        <h5 class="mb-0">Laporan <?= ucwords($get_data['judul_laporan']) ?></h5>
                    </div>
                    <hr />
                    <?php 
                    $data_foto = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM foto_kegiatan WHERE id_laporan = '$id_laporan'"));
                    $data_video = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM video_kegiatan WHERE id_laporan = '$id_laporan'"));
                    if ($data_foto > 0 OR $data_video > 0) { ?>
                    <button type="button" class="btn btn-success px-2" onClick="Javascript:window.location.href = 'index.php?page=riwayat_laporan';"><i class='bx bx-check mr-1'></i> Berhasil Mengirimkan Laporan, Check Riwayat Laporan</button>
                    <?php } else {
                    ?>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <label for="tgl" class="col-sm-3 col-form-label">Upload Foto Kegiatan</label>
                            <div class="col-sm-9">
                            <input id="image-uploadify" type="file" name="foto[]" accept="image/*" multiple>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="tgl" class="col-sm-3 col-form-label">Upload Video Kegiatan</label>
                            <div class="col-sm-9">
                            <input id="image-uploadify2" type="file" name="video[]" accept="video/*" multiple>
                            </div>
                        </div>
                        <div class="row">
                            <label class="col-sm-3 col-form-label"></label>
                            <div class="col-sm-9">
                            <input type="submit" name="submit" value="Kirim Laporan" class="btn btn-primary px-5">
                            </div>
                        </div>
                    </form>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>