<?php
require_once '../../../backend/models/PesertaKelas.php';
$pesertaModel = new PesertaKelas($conn);
$mahasiswaId = $auth->getMahasiswaId();

if (!$mahasiswaId) {
    echo "<div class='alert alert-danger'>Data mahasiswa tidak ditemukan.</div>";
    return;
}

$dataJadwal = $pesertaModel->getByMahasiswa($mahasiswaId);
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Jadwal Kuliah</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Jadwal Kuliah Anda</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen</th>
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
                            <td><?= $row['nama_dosen'] ?></td>
                            <td><?= $row['nama_kelas'] ?></td>
                            <td><?= $row['hari'] ?></td>
                            <td><?= substr($row['jam_mulai'], 0, 5) ?> - <?= substr($row['jam_selesai'], 0, 5) ?></td>
                            <td><?= $row['ruangan'] ?></td>
                        </tr>
                        <?php endwhile; 
                    else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada jadwal kuliah. Silakan isi KRS terlebih dahulu.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
