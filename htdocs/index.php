<?php
session_start();
if (isset($_POST['submit'])) {
    include "conn/conn.php";

    $nrp  = mysqli_real_escape_string($conn, $_POST['NRP']);
    $pass = mysqli_real_escape_string($conn, $_POST['pass']);

    $query = mysqli_query($conn, "SELECT * FROM staff WHERE nrp='$nrp' AND password='$pass'");
    $cek_user = mysqli_num_rows($query);

    if ($cek_user > 0) {
        $data = mysqli_fetch_array($query);

        $_SESSION['nrp'] = $nrp;
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['id_staff'] = $data['id_staff'];

        if ($data['tipe'] == "admin") {
            header("Location: admin/index.php");
            exit();
        } elseif ($data['tipe'] == "anggota") {
            header("Location: anggota/index.php");
            exit();
        }
    } else {
        $error = "NIP & Password salah, mohon cek kembali!";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta name="google-site-verification" content="googlefb61e0bd34ce377a" />
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="assets/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/icons.css" rel="stylesheet">
<link href="assets/css/app.css" rel="stylesheet">
<link rel="icon" href="assets/images/lampung.png" type="image/png" />

<title>DIGIDAG - Login</title>

<style>
/* JANGAN hapus bg-login */
body.bg-login {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-card {
    border-radius: 18px;
    border: none;
}

.logo-animate {
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

.judul-app {
    font-weight: 600;
    font-size: 18px;
    color: #333;
}
</style>
</head>

<body class="bg-login">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">

            <div class="text-center mb-4">
                <img src="assets/images/lampung.png"
                     width="90"
                     class="logo-animate img-fluid mb-3"
                     alt="Logo">

                <h5 class="judul-app">
                    Digitalisasi Dokumen Industri dan Perdagangan
                </h5>
            </div>

            <div class="card shadow-lg login-card">
                <div class="card-body p-4">

                    <?php if(isset($error)) { ?>
                        <div class="alert alert-danger text-center">
                            <?= $error ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Masukkan NIP</label>
                            <input type="text" name="NRP" class="form-control" placeholder="NIP Anda" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Masukkan Password</label>
                            <div class="input-group" id="show_hide_password">
                                <input type="password" name="pass" class="form-control" placeholder="Password" required>
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class='bx bx-hide'></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="submit" class="btn btn-warning">
                                <i class="bx bxs-lock-open"></i> Login Sekarang
                            </button>
                        </div>

                    </form>

                </div>
            </div>

            <p class="text-center mt-4 small text-light">
                © <script>document.write(new Date().getFullYear());</script>
                DIGIDAG - Disperindag Provinsi Lampung
            </p>

        </div>
    </div>
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.min.js"></script>

<script>
$(document).ready(function() {
    $("#show_hide_password button").on('click', function() {
        var input = $("#show_hide_password input");
        var icon = $("#show_hide_password i");

        if (input.attr("type") === "password") {
            input.attr("type", "text");
            icon.removeClass("bx-hide").addClass("bx-show");
        } else {
            input.attr("type", "password");
            icon.removeClass("bx-show").addClass("bx-hide");
        }
    });
});
</script>

</body>
</html>