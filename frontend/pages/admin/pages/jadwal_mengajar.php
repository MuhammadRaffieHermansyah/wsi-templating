<?php
require_once '../../../backend/models/Kelas.php';
$kelasModel = new Kelas($conn);
$dosenId = $auth->getDosenId();

if (!$dosenId) {
    echo "<div class='alert alert-danger'>Data dosen tidak ditemukan.</div>";
    return;
}

$dataJadwal = $kelasModel->getByDosen($dosenId);
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Jadwal Mengajar</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Kelas Anda</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Kuliah</th>
                        <th>Kelas</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Ruangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($dataJadwal->num_rows > 0):
                        while($row = $dataJadwal->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['nama_matkul'] ?></td>
                            <td><?= $row['nama_kelas'] ?></td>
                            <td><?= $row['hari'] ?></td>
                            <td><?= substr($row['jam_mulai'], 0, 5) ?> - <?= substr($row['jam_selesai'], 0, 5) ?></td>
                            <td><?= $row['ruangan'] ?></td>
                            <td>
                                <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#studentModal<?= $row['id'] ?>">
                                    <i class="fas fa-users"></i> Peserta
                                </button>
                            </td>
                        </tr>

                        <!-- Student List Modal -->
                        <div class="modal fade" id="studentModal<?= $row['id'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Daftar Mahasiswa - <?= $row['nama_matkul'] ?> (<?= $row['nama_kelas'] ?>)</h5>
                                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <?php
                                        require_once '../../../backend/models/PesertaKelas.php';
                                        $pesertaModel = new PesertaKelas($conn);
                                        $students = $pesertaModel->getByKelas($row['id']);
                                        ?>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>NIM</th>
                                                        <th>Nama</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if ($students->num_rows > 0): ?>
                                                        <?php while($st = $students->fetch_assoc()): ?>
                                                            <tr>
                                                                <td><?= $st['nim'] ?></td>
                                                                <td><?= $st['nama_mahasiswa'] ?></td>
                                                            </tr>
                                                        <?php endwhile; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="2" class="text-center">Belum ada peserta.</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; 
                    else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada jadwal mengajar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
