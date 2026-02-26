<?php 
session_start(); 
if (!isset($_SESSION['id_staff'])) { 
    header("Location: ../login.php"); 
    exit(); 
}
date_default_timezone_set('Asia/Jakarta'); 
?>
<!doctype html>
<html lang="en" class="color-sidebar sidebarcolor1 color-header headercolor1">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="../assets/images/lampung.png" type="image/png" />

<link href="../assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
<link href="../assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
<link href="../assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
<link href="../assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />

<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/app.css" rel="stylesheet">
<link href="../assets/css/icons.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/dark-theme.css" />
<link rel="stylesheet" href="../assets/css/semi-dark.css" />
<link rel="stylesheet" href="../assets/css/header-colors.css" />

<title>Laporan Kegiatan</title>
</head>

<body>
<div class="wrapper">

<!-- ================= SIDEBAR ================= -->
<div class="sidebar-wrapper" data-simplebar="true">
<div class="sidebar-header">
    <div>
        <img src="../assets/images/lampung.png" width="35" height="50">
    </div>
    <div>
        <h4 class="logo-text">DIGIDAG</h4>
    </div>
    <div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i></div>
</div>

<ul class="metismenu" id="menu">

<li>
<a href="index.php?page=dashboard">
<div class="parent-icon"><i class='bx bx-home'></i></div>
<div class="menu-title">Dashboard</div>
</a>
</li>

<li>
<a href="index.php?page=profile">
<div class="parent-icon"><i class='bx bx-user-circle'></i></div>
<div class="menu-title">Profile</div>
</a>
</li>

<li>
<a href="index.php?page=laporan_kegiatan">
<div class="parent-icon"><i class='bx bx-task'></i></div>
<div class="menu-title">Laporan Kegiatan</div>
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
						<li>
							<a href="index.php?page=add_jenislaporan"><i class="bx bx-book-add"></i>Tambah Jenis Laporan</a>
						</li>
						<!-- <li> <a href="index.php?page=list_anggota"><i class="bx bx-user-check"></i>List Anggota</a>
						</li> -->
					</ul>
				</li>

<li class="menu-label">Menu Pegawai</li>

<li>
<a href="javascript:;" class="has-arrow">
<div class="parent-icon"><i class='bx bx-user'></i></div>
<div class="menu-title">Pegawai</div>
</a>
<ul>
<li><a href="index.php?page=add_anggota"><i class="bx bx-user-plus"></i>Tambah Pegawai</a></li>
<li><a href="index.php?page=list_anggota"><i class="bx bx-user-check"></i>List Pegawai</a></li>
</ul>
</li>

</ul>
</div>
<!-- ================= END SIDEBAR ================= -->


<!-- ================= HEADER ================= -->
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

<script src="../assets/js/jquery.min.js"></script>
<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script src="../assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="../assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="../assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="../assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="../assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<script src="../assets/js/app.js"></script>

<script>
document.getElementById("year").textContent = new Date().getFullYear();
</script>
<script>
$(document).ready(function () {
    $('#menu').metisMenu();
});
</script>
    <script>
const wrapper = document.querySelector(".wrapper");
const toggleBtn = document.querySelector(".mobile-toggle-menu");
const sidebar = document.querySelector(".sidebar-wrapper");
const overlay = document.querySelector(".overlay");

// Toggle saat klik tombol ☰
toggleBtn.addEventListener("click", function (e) {
    e.stopPropagation();
    wrapper.classList.toggle("toggled");
});

// Tutup saat klik overlay (area gelap)
overlay.addEventListener("click", function () {
    wrapper.classList.remove("toggled");
});

// Tutup saat klik tombol panah di sidebar
document.querySelector(".toggle-icon").addEventListener("click", function () {
    wrapper.classList.remove("toggled");
});
</script>
</body>
</html>