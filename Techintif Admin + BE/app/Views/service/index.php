<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data Service | Katalog</title>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="#">Katalog</a></li>
                            <li class="breadcrumb-item active">Service</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Service</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-4">
                                <a href="<?= site_url('service/new') ?>" class="btn btn-success mb-2 me-1">
                                    <i class="mdi mdi-plus-circle me-2"></i>
                                    Add Service
                                </a>
                            </div>
                            <!-- <div class="col-sm-8">
                                <div class="text-sm-end">
                                    <button type="button" class="btn btn-primary mb-2 me-1 mdi mdi-download">Export</button>
                                    <button type="button" class="btn btn-light mb-2 mdi mdi-lock-off">Locked</button>
                                </div>
                            </div> -->
                        </div>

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
                            <div id="products-datatable_wrapper" class="dataTables_wrapper dt-bootstrap">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6"></div>
                                    <div class="col-sm-12 col-md-6"></div>
                                </div>
                                <div class="row">
                                    <div class="table-responsive">
                                        <table id="selection-datatable" class="table dt-responsive nowrap w-100">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Title</th>
                                                    <th>Content</th>
                                                    <th>Created at</th>
                                                    <th>Updated at</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($service as $key =>  $value) : ?>
                                                    <tr>
                                                        <td><?= $key + 1 ?></td>
                                                        <td><?= strlen($value->title) > 10 ? substr($value->title, 0, 10) . '...' : $value->title ?></td>
                                                        <td>
                                                            <!-- Memotong konten dan menampilkannya dengan batasan karakter -->
                                                            <?= strlen($value->content) > 10 ? substr($value->content, 0, 10) . '...' : $value->content ?>
                                                        </td>
                                                        <td><?= $value->created_at ?></td>
                                                        <td><?= $value->updated_at ?></td>
                                                        <td class="table-action">
                                                        <a href="#" class="action-icon" data-bs-toggle="modal" data-bs-target="#detailModal" onclick="showDetail(<?= htmlspecialchars(json_encode($value), ENT_QUOTES, 'UTF-8') ?>)"> <i class="mdi mdi-eye"></i></a>
                                                            <a href="<?= site_url('service/edit/' . $value->service_id) ?>" class="action-icon"> <i class="mdi mdi-pencil"></i></a>
                                                            <form action="<?= site_url('service/delete/' . $value->service_id) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
                                                                <!--csrf disini kalau ditambahkan-->
                                                                <button class="action-icon" style="background: none; border: none;">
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

                 <!-- Modal Detail -->
        <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailModalLabel">Detail News</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Title:</strong> <span id="detailTitle"></span></p>
                        <p><strong>Content:</strong> <span id="detailContent"></span></p>
                        <p><strong>Created at:</strong> <span id="detailCreated"></span></p>
                        <p><strong>Updated at:</strong> <span id="detailUpdated"></span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function showDetail(news) {
        document.getElementById('detailTitle').innerText = news.title;
        document.getElementById('detailContent').innerHTML = news.content; // Menggunakan innerHTML agar HTML dari CKEditor tetap berfungsi
        document.getElementById('detailCreated').innerText = news.created_at;
        document.getElementById('detailUpdated').innerText = news.updated_at;
    }
</script>

<?= $this->endSection(); ?>
