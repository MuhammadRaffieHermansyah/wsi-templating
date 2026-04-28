<?php
$role = $auth->getUserRole();
$userName = $auth->getUserName();

// Fetch counts for Admin
$countJurusan = 0; $countProdi = 0; $countDosen = 0; $countMahasiswa = 0;
if ($role == 'admin') {
    $countJurusan = $conn->query("SELECT COUNT(*) as total FROM jurusan")->fetch_assoc()['total'];
    $countProdi = $conn->query("SELECT COUNT(*) as total FROM prodi")->fetch_assoc()['total'];
    $countDosen = $conn->query("SELECT COUNT(*) as total FROM dosen")->fetch_assoc()['total'];
    $countMahasiswa = $conn->query("SELECT COUNT(*) as total FROM mahasiswa")->fetch_assoc()['total'];
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Selamat Datang</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $userName ?> (<?= ucfirst($role) ?>)</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($role == 'admin'): ?>
<div class="row">
    <!-- Jurusan Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Jurusan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $countJurusan ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-building fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Prodi Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Prodi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $countProdi ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dosen Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Dosen</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $countDosen ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mahasiswa Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Mahasiswa</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $countMahasiswa ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Enrollments -->
<div class="row">
    <div class="col-xl-12 col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Pendaftaran KRS Terbaru</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Mata Kuliah</th>
                                <th>Kelas</th>
                                <th>Waktu Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent = $conn->query("SELECT m.nama_mahasiswa, mk.nama_matkul, k.nama_kelas, pk.created_at 
                                                   FROM peserta_kelas pk 
                                                   JOIN mahasiswa m ON pk.mahasiswa_id = m.id 
                                                   JOIN kelas k ON pk.kelas_id = k.id 
                                                   JOIN mata_kuliah mk ON k.matkul_id = mk.id 
                                                   ORDER BY pk.created_at DESC LIMIT 5");
                            if ($recent->num_rows > 0):
                                while($r = $recent->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $r['nama_mahasiswa'] ?></td>
                                    <td><?= $r['nama_matkul'] ?></td>
                                    <td><?= $r['nama_kelas'] ?></td>
                                    <td><?= date('d M Y, H:i', strtotime($r['created_at'])) ?></td>
                                </tr>
                                <?php endwhile;
                            else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada aktivitas pendaftaran.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php elseif ($role == 'dosen'): ?>
<?php
$dosenId = $auth->getDosenId();
$today = date('l'); // Sunday, Monday, etc.
$hari_map = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];
$hari_ini = $hari_map[$today];

$stmt_today = $conn->prepare("SELECT k.*, mk.nama_matkul FROM kelas k 
                            JOIN mata_kuliah mk ON k.matkul_id = mk.id 
                            WHERE k.dosen_id = ? AND k.hari = ?");
$stmt_today->bind_param("is", $dosenId, $hari_ini);
$stmt_today->execute();
$todaySchedule = $stmt_today->get_result();
?>
<div class="row">
    <div class="col-xl-8 col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Jadwal Mengajar Hari Ini (<?= $hari_ini ?>)</h6>
                <a href="?page=jadwal_mengajar" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Matakuliah</th>
                                <th>Kelas</th>
                                <th>Jam</th>
                                <th>Ruangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($todaySchedule->num_rows > 0): ?>
                                <?php while($s = $todaySchedule->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $s['nama_matkul'] ?></td>
                                        <td><?= $s['nama_kelas'] ?></td>
                                        <td><?= substr($s['jam_mulai'], 0, 5) ?> - <?= substr($s['jam_selesai'], 0, 5) ?></td>
                                        <td><?= $s['ruangan'] ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada jadwal mengajar hari ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php elseif ($role == 'mahasiswa'): ?>
<?php
$mahasiswaId = $auth->getMahasiswaId();
$today = date('l');
$hari_map = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];
$hari_ini = $hari_map[$today];

$stmt_today_m = $conn->prepare("SELECT k.*, mk.nama_matkul, d.nama_dosen FROM peserta_kelas pk 
                              JOIN kelas k ON pk.kelas_id = k.id 
                              JOIN mata_kuliah mk ON k.matkul_id = mk.id 
                              JOIN dosen d ON k.dosen_id = d.id 
                              WHERE pk.mahasiswa_id = ? AND k.hari = ?");
$stmt_today_m->bind_param("is", $mahasiswaId, $hari_ini);
$stmt_today_m->execute();
$todayScheduleM = $stmt_today_m->get_result();
?>
<div class="row">
    <div class="col-xl-8 col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Jadwal Kuliah Hari Ini (<?= $hari_ini ?>)</h6>
                <a href="?page=jadwal_kuliah" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Matakuliah</th>
                                <th>Dosen</th>
                                <th>Jam</th>
                                <th>Ruangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($todayScheduleM->num_rows > 0): ?>
                                <?php while($s = $todayScheduleM->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $s['nama_matkul'] ?></td>
                                        <td><?= $s['nama_dosen'] ?></td>
                                        <td><?= substr($s['jam_mulai'], 0, 5) ?> - <?= substr($s['jam_selesai'], 0, 5) ?></td>
                                        <td><?= $s['ruangan'] ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada jadwal kuliah hari ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-12 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Akademik</h6>
            </div>
            <div class="card-body text-center">
                <i class="fas fa-book fa-3x text-gray-300 mb-3"></i>
                <p>Belum mengisi KRS atau ingin menambah mata kuliah?</p>
                <a href="?page=krs" class="btn btn-success btn-block">Isi KRS Sekarang</a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>