<?php
require_once '../../../backend/models/MataKuliah.php';
require_once '../../../backend/models/Prodi.php';
$matkulModel = new MataKuliah($conn);
$prodiModel = new Prodi($conn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $matkulModel->create($_POST['prodi_id'], $_POST['kode'], $_POST['nama'], $_POST['sks']);
    } elseif (isset($_POST['edit'])) {
        $matkulModel->update($_POST['id'], $_POST['prodi_id'], $_POST['kode'], $_POST['nama'], $_POST['sks']);
    } elseif (isset($_POST['delete'])) {
        $matkulModel->delete($_POST['id']);
    }
}

$dataMatkul = $matkulModel->getAll();
$dataProdi = $prodiModel->getAll();
$prodis = [];
while($p = $dataProdi->fetch_assoc()) $prodis[] = $p;
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Manajemen Mata Kuliah</h1>
    <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#addModal">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Matkul
    </button>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Kuliah</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>Kode</th>
                        <th>Nama Mata Kuliah</th>
                        <th class="text-center">SKS</th>
                        <th>Program Studi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = $dataMatkul->fetch_assoc()): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><span class="badge badge-secondary badge-custom"><?= $row['kode_matkul'] ?></span></td>
                        <td class="font-weight-bold text-dark"><?= $row['nama_matkul'] ?></td>
                        <td class="text-center"><?= $row['sks'] ?></td>
                        <td><span class="badge badge-info badge-custom"><?= $row['nama_prodi'] ?></span></td>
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
                                        <h5 class="modal-title">Edit Mata Kuliah</h5>
                                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="form-group">
                                            <label>Prodi</label>
                                            <select name="prodi_id" class="form-control" required>
                                                <?php foreach($prodis as $p): ?>
                                                <option value="<?= $p['id'] ?>" <?= $p['id'] == $row['prodi_id'] ? 'selected' : '' ?>><?= $p['nama_prodi'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Kode Matkul</label>
                                            <input type="text" name="kode" class="form-control" value="<?= $row['kode_matkul'] ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Nama Mata Kuliah</label>
                                            <input type="text" name="nama" class="form-control" value="<?= $row['nama_matkul'] ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>SKS</label>
                                            <input type="number" name="sks" class="form-control" value="<?= $row['sks'] ?>" required>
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

                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteModal<?= $row['id'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <form method="POST">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Hapus Mata Kuliah</h5>
                                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        Apakah Anda yakin ingin menghapus matkul <strong><?= $row['nama_matkul'] ?></strong>?
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                                        <button class="btn btn-danger" type="submit" name="delete">Hapus</button>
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
                    <h5 class="modal-title">Tambah Mata Kuliah</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Prodi</label>
                        <select name="prodi_id" class="form-control" required>
                            <option value="">Pilih Prodi</option>
                            <?php foreach($prodis as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= $p['nama_prodi'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kode Matkul</label>
                        <input type="text" name="kode" class="form-control" placeholder="Contoh: MK001" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Mata Kuliah</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Pemrograman Web" required>
                    </div>
                    <div class="form-group">
                        <label>SKS</label>
                        <input type="number" name="sks" class="form-control" value="2" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" type="submit" name="add">Tambah</button>
                </div>
            </div>
        </form>
    </div>
</div>
