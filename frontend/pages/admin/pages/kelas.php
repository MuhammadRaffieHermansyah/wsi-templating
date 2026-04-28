<?php
require_once '../../../backend/models/Kelas.php';
require_once '../../../backend/models/MataKuliah.php';
require_once '../../../backend/models/Dosen.php';
$kelasModel = new Kelas($conn);
$matkulModel = new MataKuliah($conn);
$dosenModel = new Dosen($conn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $kelasModel->create(
            $_POST['matkul_id'], 
            $_POST['dosen_id'], 
            $_POST['nama_kelas'], 
            $_POST['hari'], 
            $_POST['jam_mulai'], 
            $_POST['jam_selesai'], 
            $_POST['ruangan']
        );
    } elseif (isset($_POST['edit'])) {
        $kelasModel->update(
            $_POST['id'], 
            $_POST['matkul_id'], 
            $_POST['dosen_id'], 
            $_POST['nama_kelas'], 
            $_POST['hari'], 
            $_POST['jam_mulai'], 
            $_POST['jam_selesai'], 
            $_POST['ruangan']
        );
    } elseif (isset($_POST['delete'])) {
        $kelasModel->delete($_POST['id']);
    }
}

$dataKelas = $kelasModel->getAll();
$dataMatkul = $matkulModel->getAll();
$dataDosen = $dosenModel->getAll();

$matkuls = []; while($m = $dataMatkul->fetch_assoc()) $matkuls[] = $m;
$dosens = []; while($d = $dataDosen->fetch_assoc()) $dosens[] = $d;

$hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Penjadwalan Kelas</h1>
    <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#addModal">
        <i class="fas fa-calendar-plus fa-sm text-white-50"></i> Buat Jadwal
    </button>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Kuliah</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen</th>
                        <th>Kelas</th>
                        <th>Waktu & Ruangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = $dataKelas->fetch_assoc()): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><span class="font-weight-bold text-dark"><?= $row['nama_matkul'] ?></span></td>
                        <td><?= $row['nama_dosen'] ?></td>
                        <td><span class="badge badge-primary badge-custom"><?= $row['nama_kelas'] ?></span></td>
                        <td>
                            <div class="small text-gray-800"><i class="fas fa-clock fa-fw mr-1"></i><?= $row['hari'] ?>, <?= substr($row['jam_mulai'], 0, 5) ?> - <?= substr($row['jam_selesai'], 0, 5) ?></div>
                            <div class="small font-weight-bold text-primary"><i class="fas fa-map-marker-alt fa-fw mr-1"></i><?= $row['ruangan'] ?></div>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <button class="btn btn-warning btn-sm mr-2" data-toggle="modal" data-target="#editModal<?= $row['id'] ?>" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal<?= $row['id'] ?>" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <form method="POST">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Jadwal</h5>
                                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="form-group">
                                            <label>Mata Kuliah</label>
                                            <select name="matkul_id" class="form-control" required>
                                                <?php foreach($matkuls as $m): ?>
                                                <option value="<?= $m['id'] ?>" <?= $m['id'] == $row['matkul_id'] ? 'selected' : '' ?>><?= $m['nama_matkul'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Dosen</label>
                                            <select name="dosen_id" class="form-control" required>
                                                <?php foreach($dosens as $d): ?>
                                                <option value="<?= $d['id'] ?>" <?= $d['id'] == $row['dosen_id'] ? 'selected' : '' ?>><?= $d['nama_dosen'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label>Nama Kelas</label>
                                                <input type="text" name="nama_kelas" class="form-control" value="<?= $row['nama_kelas'] ?>" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Ruangan</label>
                                                <input type="text" name="ruangan" class="form-control" value="<?= $row['ruangan'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Hari</label>
                                            <select name="hari" class="form-control" required>
                                                <?php foreach($hari_list as $h): ?>
                                                <option value="<?= $h ?>" <?= $h == $row['hari'] ? 'selected' : '' ?>><?= $h ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label>Jam Mulai</label>
                                                <input type="time" name="jam_mulai" class="form-control" value="<?= $row['jam_mulai'] ?>" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Jam Selesai</label>
                                                <input type="time" name="jam_selesai" class="form-control" value="<?= $row['jam_selesai'] ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                                        <button class="btn btn-primary" type="submit" name="edit">Simpan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form method="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jadwal Baru</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Mata Kuliah</label>
                        <select name="matkul_id" class="form-control" required>
                            <option value="">Pilih Matkul</option>
                            <?php foreach($matkuls as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= $m['nama_matkul'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Dosen Pengampu</label>
                        <select name="dosen_id" class="form-control" required>
                            <option value="">Pilih Dosen</option>
                            <?php foreach($dosens as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= $d['nama_dosen'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: TI-2A" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Ruangan</label>
                            <input type="text" name="ruangan" class="form-control" placeholder="Contoh: LPR-1" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Hari</label>
                        <select name="hari" class="form-control" required>
                            <?php foreach($hari_list as $h): ?>
                            <option value="<?= $h ?>"><?= $h ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" type="submit" name="add">Buat Jadwal</button>
                </div>
            </div>
        </form>
    </div>
</div>
