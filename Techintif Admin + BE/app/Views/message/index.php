<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data Message | Katalog</title>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="<?= site_url('home') ?>">Katalog</a></li>
                            <li class="breadcrumb-item"><a href="#">Menu</a></li>
                            <li class="breadcrumb-item active">Message</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Message</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">

                            <?php if (session()->getFlashdata('success')) : ?>
                                <div class="alert alert-success alert-dismissible show data">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">x</button>
                                        <b>Success !</b>
                                        <?= session()->getFlashdata('success') ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="table-responsive">
                                <div id="products-datatable_wrapper" class="dataTables_wrapper dt-bootstrap"></div>
                                <div class="row">
                                    <div class="table-responsive">
                                        <table id="selection-datatable" class="table dt-responsive nowrap w-100">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Nama Perusahaan</th>
                                                    <th>Jenis Industri</th>
                                                    <th>Alamat Industri</th>
                                                    <th>No Telepon</th>
                                                    <th>Informasi</th>
                                                    <th>Pesan & Kebutuhan</th>
                                                    <th>Created at</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($message as $key =>  $value) : ?>
                                                    <tr>
                                                        <td><?= $key + 1 ?></td>
                                                        <td><?= $value->name ?></td>
                                                        <td><?= $value->email ?></td>
                                                        <td><?= $value->nama_perusahaan ?></td>
                                                        <td><?= $value->jenis_industri ?></td>
                                                        <td><?= $value->alamat_perusahaan ?></td>
                                                        <td><?= $value->no_telepon ?></td>
                                                        <td><?= $value->info ?></td>
                                                        <td><?= $value->message_content ?></td>
                                                        <td><?= $value->created_at ?></td>
                                                        <td class="table-action">
                                                            <!-- Tombol Lihat Detail -->
                                                            <button class="btn btn-sm text-primary" data-bs-toggle="modal" data-bs-target="#detailModal" 
                                                                onclick="showDetail(
                                                                    '<?= $value->name ?>', 
                                                                    '<?= $value->email ?>', 
                                                                    '<?= $value->nama_perusahaan ?>', 
                                                                    '<?= $value->jenis_industri ?>', 
                                                                    '<?= $value->alamat_perusahaan ?>', 
                                                                    '<?= $value->no_telepon ?>', 
                                                                    '<?= $value->info ?>', 
                                                                    '<?= $value->message_content ?>', 
                                                                    '<?= $value->created_at ?>'
                                                                )">
                                                                <i class="mdi mdi-eye"></i>
                                                            </button>

                                                            <!-- Tombol Delete -->
                                                            <form action="<?= site_url('message/delete/' . $value->message_id) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
                                                                <button class="btn btn-sm text-danger" style="background: none; border: none;">
                                                                    <i class="mdi mdi-delete"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div> 
</section>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail Pesan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <tr>
                        <th>Nama</th>
                        <td id="detailName"></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td id="detailEmail"></td>
                    </tr>
                    <tr>
                        <th>Nama Perusahaan</th>
                        <td id="detailNamaPerusahaan"></td>
                    </tr>
                    <tr>
                        <th>Jenis Industri</th>
                        <td id="detailJenisIndustri"></td>
                    </tr>
                    <tr>
                        <th>Alamat Perusahaan</th>
                        <td id="detailAlamatPerusahaan"></td>
                    </tr>
                    <tr>
                        <th>No Telepon</th>
                        <td id="detailNoTelepon"></td>
                    </tr>
                    <tr>
                        <th>Informasi</th>
                        <td id="detailInfo"></td>
                    </tr>
                    <tr>
                        <th>Pesan & Kebutuhan</th>
                        <td id="detailMessageContent"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td id="detailCreatedAt"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Script untuk menampilkan data di modal -->
<script>
function showDetail(name, email, nama_perusahaan, jenis_industri, alamat_perusahaan, no_telepon, info, message_content, created_at) {
    document.getElementById("detailName").innerText = name;
    document.getElementById("detailEmail").innerText = email;
    document.getElementById("detailNamaPerusahaan").innerText = nama_perusahaan;
    document.getElementById("detailJenisIndustri").innerText = jenis_industri;
    document.getElementById("detailAlamatPerusahaan").innerText = alamat_perusahaan;
    document.getElementById("detailNoTelepon").innerText = no_telepon;
    document.getElementById("detailInfo").innerText = info;
    document.getElementById("detailMessageContent").innerText = message_content;
    document.getElementById("detailCreatedAt").innerText = created_at;
}
</script>

<?= $this->endSection(); ?>
