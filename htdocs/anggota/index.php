<?php
session_start();
if (!isset($_SESSION['id_staff'])) {
	header("Location: ../login.php");
	exit();
}
?>

<?php
date_default_timezone_set('Asia/Jakarta');
?>
<!doctype html>
<html lang="en" class="color-sidebar sidebarcolor7 color-header headercolor2">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="../assets/images/lampung.png" type="image/png" />
	<!--plugins-->
	<link href="../assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
	<link href="../assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
	<link href="../assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
	<link href="../assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
	<link href="../assets/plugins/fancy-file-uploader/fancy_fileupload.css" rel="stylesheet" />
	<link href="../assets/plugins/Drag-And-Drop/dist/imageuploadify.min.css" rel="stylesheet" />
	<!-- loader-->
	<link href="../assets/css/pace.min.css" rel="stylesheet" />
	<script src="../assets/js/pace.min.js"></script>
	<!-- Bootstrap CSS -->
	<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
	<link href="../assets/css/app.css" rel="stylesheet">
	<link href="../assets/css/icons.css" rel="stylesheet">
	<!-- Theme Style CSS -->
	<link rel="stylesheet" href="../assets/css/dark-theme.css" />
	<link rel="stylesheet" href="../assets/css/semi-dark.css" />
	<link rel="icon" href="assets/images/lampung.png" type="image/png" />
	<title>Laporan Kegiatan</title>
</head>

<body>
	<!--wrapper-->
	<div class="wrapper">
		<!--sidebar wrapper -->
		<div class="sidebar-wrapper" data-simplebar="true">
			<div class="sidebar-header">
				<div>
					<img src="../assets/images/lampung.png" width="35px" height="50px" alt="logo icon">
				</div>
				<div>
					<h4 class="logo-text">DIGIDAG</h4>
				</div>
				<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
				</div>
			</div>
			<!--navigation-->
			<ul class="metismenu" id="menu">
				<li>
					<a href="index.php?page=dashboard">
						<div class="parent-icon"><i class='bx bx-home'></i>
						</div>
						<div class="menu-title">Dashboard</div>
					</a>
				</li>
				<li>
					<a href="index.php?page=profile">
						<div class="parent-icon"><i class='bx bx-user-circle'></i>
						</div>
						<div class="menu-title">Profile</div>
					</a>
				</li>
				<li class="menu-label">Menu Laporan</li>
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-chalkboard'></i>
						</div>
						<div class="menu-title">Laporan</div>
					</a>
					<ul>
						<li>
							<a href="index.php?page=add_laporan"><i class="bx bx-calendar-star"></i>Buat Laporan</a>
						</li>
						<li>
							<a href="index.php?page=riwayat_laporan"><i class="bx bx-history"></i>Riwayat Laporan</a>
						</li>
					</ul>
				</li>
			</ul>
			<!--end navigation-->
		</div>
		<!--end sidebar wrapper -->
		<!--start header -->
		<header>
			<header>
<div class="topbar d-flex align-items-center">
<nav class="navbar navbar-expand w-100">

    <!-- Toggle Sidebar -->
    <div class="mobile-toggle-menu">
        <i class='bx bx-menu'></i>
    </div>

    <!-- SEARCH -->
    <div class="search-bar flex-grow-1 px-3">
        <form method="GET" action="index.php" class="position-relative">
            <input type="hidden" name="page" value="search">

            <input type="text"
                   name="keyword"
                   class="form-control"
                   placeholder="Cari Disini..."
                   required>

            <button type="submit"
                    style="position:absolute;right:10px;top:50%;transform:translateY(-50%);
                           border:none;background:none;">
                <i class='bx bx-search'></i>
            </button>
        </form>
    </div>

    <!-- RIGHT MENU -->
    <div class="ms-auto d-flex align-items-center">

        <!-- PROFILE -->
        <div class="dropdown">
            <a class="d-flex align-items-center nav-link dropdown-toggle"
               href="#"
               role="button"
               data-bs-toggle="dropdown"
               aria-expanded="false">

                <img src="../assets/images/team.png"
                     class="rounded-circle"
                     width="40"
                     height="40">

                <div class="ms-2">
                    <div class="fw-bold"><?= ucwords($_SESSION['nama']); ?></div>
                    <small>Administrator</small>
                </div>
            </a>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="index.php?page=profile">
                        <i class="bx bx-user"></i> Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="logout.php">
                        <i class="bx bx-log-out-circle"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

    </div>

</nav>
</div>
</header>
		<!--end header -->

		<!--start page wrapper -->
		<div class="page-wrapper">
			<div class="page-content">
				<?php
				if (isset($_GET['page'])) {
					$page = $_GET['page'];

					switch ($page) {
						case 'dashboard':
							include "home.php";
							break;
						case 'profile':
							include "profile.php";
							break;
						case 'laporan_kegiatan':
							include "laporan_kegiatan.php";
							break;
						case 'confirm_laporan':
							include "laporan/confirm_laporan.php";
							break;
						case 'tolak_laporan':
							include "laporan/tolak_laporan.php";
							break;
							//anggota
						case 'add_anggota':
							include "staff/add_anggota.php";
							break;
						case 'list_anggota':
							include "staff/list_anggota.php";
							break;
						case 'edit_anggota':
							include "staff/edit_anggota.php";
							break;
						case 'delete_anggota':
							include "staff/delete_anggota.php";
							break;
							// laporan
						case 'add_laporan':
							include "laporan/add_laporan.php";
							break;
						case 'upload_laporan':
							include "laporan/upload_laporan.php";
							break;
						case 'edit_laporan':
							include "laporan/edit_laporan.php";
							break;
						case 'delete_laporan':
							include "laporan/delete_laporan.php";
							break;
						case 'riwayat_laporan':
							include "laporan/riwayat_laporan.php";
							break;
						case 'add_jenislaporan':
							include "laporan/add_jenis_laporan.php";
							break;
						case 'delete_jenis_laporan':
							include "laporan/delete_jenis_laporan.php";
							break;
                            case 'search':
    						include "search.php";
   							 break;
                            case 'detail_laporan':
    include "laporan/detail_laporan.php";
    break;
                            
                          
                            
						default:
							echo "<center><h3>Maaf. Halaman tidak di temukan !</h3></center>";
							break;
					}
				} else {
					include "home.php";
				}

				?>
			</div>
		</div>
		<!--end page wrapper -->
		<!--start overlay-->
		<div class="overlay toggle-icon"></div>
		<!--end overlay-->
		<!--Start Back To Top Button--> <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
		<!--End Back To Top Button-->
			<footer class="page-footer text-center">
    <p class="mb-0">
        © <span id="year"></span> 
        DIGIDAG - Dinas Perindustrian dan Perdagangan Provinsi Lampung.
        All Rights Reserved.
    </p>
</footer>
	</div>
	<!--end wrapper-->
	<!-- Bootstrap JS -->
	<script src="../assets/js/bootstrap.bundle.min.js"></script>
	<!--plugins-->
	<script src="../assets/js/jquery.min.js"></script>
	<script src="../assets/plugins/simplebar/js/simplebar.min.js"></script>
	<script src="../assets/plugins/metismenu/js/metisMenu.min.js"></script>
	<script src="../assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
	<script src="../assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
	<script src="../assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('isi_laporan');
</script>
	<script src="../assets/plugins/fancy-file-uploader/jquery.ui.widget.js"></script>
	<script src="../assets/plugins/fancy-file-uploader/jquery.fileupload.js"></script>
	<script src="../assets/plugins/fancy-file-uploader/jquery.iframe-transport.js"></script>
	<script src="../assets/plugins/fancy-file-uploader/jquery.fancy-fileupload.js"></script>
	<script src="../assets/plugins/Drag-And-Drop/dist/imageuploadify.min.js"></script>
<script>
$(document).ready(function() {

    // Show hide password
    $("#show_hide_password a").on('click', function(event) {
        event.preventDefault();
        if ($('#show_hide_password input').attr("type") == "text") {
            $('#show_hide_password input').attr('type', 'password');
            $('#show_hide_password i').addClass("bx-hide").removeClass("bx-show");
        } else {
            $('#show_hide_password input').attr('type', 'text');
            $('#show_hide_password i').removeClass("bx-hide").addClass("bx-show");
        }
    });

    // Auto hide alert
    setTimeout(function() {
        $(".alert").fadeTo(1000, 0).slideUp(1000, function() {
            $(this).remove();
        });
    }, 2000);

    // DataTable
    $('#example').DataTable();

    var table = $('#example2').DataTable({
        lengthChange: false,
        buttons: ['copy', 'excel', 'pdf', 'print']
    });

    table.buttons().container()
        .appendTo('#example2_wrapper .col-md-6:eq(0)');

    // Image Uploadify
    $('#image-uploadify, #image-uploadify2').imageuploadify();

});


    }
});
</script>
			<script>
$(document).ready(function () {
    $('#menu').metisMenu();
});
</script>

	<!--app JS-->
	<script src="../assets/js/app.js"></script>
</body>

</html>