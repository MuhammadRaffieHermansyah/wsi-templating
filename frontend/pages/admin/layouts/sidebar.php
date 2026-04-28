<?php
$role = $auth->getUserRole();
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-university"></i>
        </div>
        <div class="sidebar-brand-text mx-3">SIAKAD <sup>Lite</sup></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item <?= $page == 'home' ? 'active' : '' ?>">
        <a class="nav-link" href="index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <?php if ($role == 'admin'): ?>
    <!-- Heading -->
    <div class="sidebar-heading">
        Master Data
    </div>

    <li class="nav-item <?= in_array($page, ['jurusan', 'prodi', 'dosen', 'mahasiswa', 'matkul']) ? 'active' : '' ?>">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMaster" aria-expanded="true"
            aria-controls="collapseMaster">
            <i class="fas fa-fw fa-database"></i>
            <span>Data Master</span>
        </a>
        <div id="collapseMaster" class="collapse <?= in_array($page, ['jurusan', 'prodi', 'dosen', 'mahasiswa', 'matkul']) ? 'show' : '' ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item <?= $page == 'jurusan' ? 'active' : '' ?>" href="?page=jurusan">Jurusan</a>
                <a class="collapse-item <?= $page == 'prodi' ? 'active' : '' ?>" href="?page=prodi">Prodi</a>
                <a class="collapse-item <?= $page == 'dosen' ? 'active' : '' ?>" href="?page=dosen">Dosen</a>
                <a class="collapse-item <?= $page == 'mahasiswa' ? 'active' : '' ?>" href="?page=mahasiswa">Mahasiswa</a>
                <a class="collapse-item <?= $page == 'matkul' ? 'active' : '' ?>" href="?page=matkul">Mata Kuliah</a>
            </div>
        </div>
    </li>

    <div class="sidebar-heading">
        Akademik
    </div>
    <li class="nav-item <?= $page == 'kelas' ? 'active' : '' ?>">
        <a class="nav-link" href="?page=kelas">
            <i class="fas fa-fw fa-calendar-alt"></i>
            <span>Penjadwalan Kelas</span></a>
    </li>

    <?php elseif ($role == 'dosen'): ?>
    <div class="sidebar-heading">
        Dosen
    </div>
    <li class="nav-item <?= $page == 'jadwal_mengajar' ? 'active' : '' ?>">
        <a class="nav-link" href="?page=jadwal_mengajar">
            <i class="fas fa-fw fa-chalkboard-teacher"></i>
            <span>Jadwal Mengajar</span></a>
    </li>

    <?php elseif ($role == 'mahasiswa'): ?>
    <div class="sidebar-heading">
        Mahasiswa
    </div>
    <li class="nav-item <?= $page == 'jadwal_kuliah' ? 'active' : '' ?>">
        <a class="nav-link" href="?page=jadwal_kuliah">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Jadwal Kuliah</span></a>
    </li>
    <li class="nav-item <?= $page == 'krs' ? 'active' : '' ?>">
        <a class="nav-link" href="?page=krs">
            <i class="fas fa-fw fa-book"></i>
            <span>KRS (Kartu Studi)</span></a>
    </li>
    <?php endif; ?>


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->