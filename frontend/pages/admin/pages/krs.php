<?php
require_once '../../../backend/models/PesertaKelas.php';
require_once '../../../backend/models/Kelas.php';
$pesertaModel = new PesertaKelas($conn);
$kelasModel = new Kelas($conn);
$mahasiswaId = $auth->getMahasiswaId();

if (!$mahasiswaId) {
    echo "<div class='alert alert-danger'>Data mahasiswa tidak ditemukan.</div>";
    return;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enroll'])) {
    $pesertaModel->enroll($_POST['kelas_id'], $mahasiswaId);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['unenroll'])) {
    $pesertaModel->unenroll($_POST['id']);
}

$dataKRS = $pesertaModel->getByMahasiswa($mahasiswaId);

// Get student's prodi_id
$stmt_prodi = $conn->prepare("SELECT prodi_id FROM mahasiswa WHERE id = ?");
$stmt_prodi->bind_param("i", $mahasiswaId);
$stmt_prodi->execute();
$prodi_res = $stmt_prodi->get_result()->fetch_assoc();
$prodiId = $prodi_res['prodi_id'];

$availableClasses = $kelasModel->getByProdi($prodiId);

$krs_ids = [];
$currentKRS = [];
while($k = $dataKRS->fetch_assoc()) {
    $currentKRS[] = $k;
    $krs_ids[] = $k['kelas_id'];
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kartu Rencana Studi (KRS)</h1>
    <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#enrollModal">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Mata Kuliah
    </button>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Mata Kuliah Diambil</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Dosen</th>
                        <th>Kelas</th>
                        <th>Jadwal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $totalSKS = 0;
                    if (count($currentKRS) > 0):
                        foreach($currentKRS as $row): 
                        $totalSKS += $row['sks'];
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['nama_matkul'] ?></td>
                            <td><?= $row['sks'] ?></td>
                            <td><?= $row['nama_dosen'] ?></td>
                            <td><?= $row['nama_kelas'] ?></td>
                            <td><?= $row['hari'] ?>, <?= substr($row['jam_mulai'], 0, 5) ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Batalkan pengambilan mata kuliah ini?')">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" name="unenroll" class="btn btn-danger btn-sm">
                                        <i class="fas fa-times"></i> Batal
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; 
                    else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada mata kuliah yang diambil.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" class="text-right">Total SKS:</th>
                        <th colspan="5"><?= $totalSKS ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Enroll Modal -->
<div class="modal fade" id="enrollModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pilih Mata Kuliah</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Matkul</th>
                                <th>Kelas</th>
                                <th>Dosen</th>
                                <th>Jadwal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $availableClasses->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['nama_matkul'] ?></td>
                                <td><?= $row['nama_kelas'] ?></td>
                                <td><?= $row['nama_dosen'] ?></td>
                                <td><?= $row['hari'] ?>, <?= substr($row['jam_mulai'], 0, 5) ?></td>
                                <td>
                                    <?php if(in_array($row['id'], $krs_ids)): ?>
                                        <button class="btn btn-success btn-sm" disabled>Sudah Diambil</button>
                                    <?php else: ?>
                                        <form method="POST">
                                            <input type="hidden" name="kelas_id" value="<?= $row['id'] ?>">
                                            <button type="submit" name="enroll" class="btn btn-primary btn-sm">Ambil</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
