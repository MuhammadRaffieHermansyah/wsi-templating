<?php
require_once '../../../backend/models/Prodi.php';
require_once '../../../backend/models/Jurusan.php';
$prodiModel = new Prodi($conn);
$jurusanModel = new Jurusan($conn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $prodiModel->create($_POST['jurusan_id'], $_POST['kode'], $_POST['nama']);
    } elseif (isset($_POST['edit'])) {
        $prodiModel->update($_POST['id'], $_POST['jurusan_id'], $_POST['kode'], $_POST['nama']);
    } elseif (isset($_POST['delete'])) {
        $prodiModel->delete($_POST['id']);
    }
}

$dataProdi = $prodiModel->getAll();
$dataJurusan = $jurusanModel->getAll();
$jurusans = [];
while($j = $dataJurusan->fetch_assoc()) $jurusans[] = $j;
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Manajemen Program Studi</h1>
    <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#addModal">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Prodi
    </button>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Prodi</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>Jurusan</th>
                        <th>Kode Prodi</th>
                        <th>Nama Program Studi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = $dataProdi->fetch_assoc()): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><span class="badge badge-info badge-custom"><?= $row['nama_jurusan'] ?></span></td>
                        <td><span class="badge badge-secondary badge-custom"><?= $row['kode_prodi'] ?></span></td>
                        <td class="font-weight-bold text-dark"><?= $row['nama_prodi'] ?></td>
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
                                        <h5 class="modal-title">Edit Prodi</h5>
                                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="form-group">
                                            <label>Jurusan</label>
                                            <select name="jurusan_id" class="form-control" required>
                                                <?php foreach($jurusans as $j): ?>
                                                <option value="<?= $j['id'] ?>" <?= $j['id'] == $row['jurusan_id'] ? 'selected' : '' ?>><?= $j['nama_jurusan'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Kode Prodi</label>
                                            <input type="text" name="kode" class="form-control" value="<?= $row['kode_prodi'] ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Nama Prodi</label>
                                            <input type="text" name="nama" class="form-control" value="<?= $row['nama_prodi'] ?>" required>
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
                                        <h5 class="modal-title">Hapus Prodi</h5>
                                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        Apakah Anda yakin ingin menghapus prodi <strong><?= $row['nama_prodi'] ?></strong>?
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
                    <h5 class="modal-title">Tambah Prodi</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Jurusan</label>
                        <select name="jurusan_id" class="form-control" required>
                            <option value="">Pilih Jurusan</option>
                            <?php foreach($jurusans as $j): ?>
                            <option value="<?= $j['id'] ?>"><?= $j['nama_jurusan'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kode Prodi</label>
                        <input type="text" name="kode" class="form-control" placeholder="Contoh: D4-TI" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Prodi</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Teknik Informatika" required>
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
