<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data Logo Navbar | Katalog</title>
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
                            <li class="breadcrumb-item active">Logo Navbar</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Logo Navbar</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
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
                            <table id="selection-datatable" class="table dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Status</th>
                                    <th>Image</th>
                                    <th>Updated at</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                                <tbody>
                                    <?php foreach ($top_logo as $key =>  $value) : ?>
                                        <tr>
                                            <td><?= $key + 1 ?></td>
                                            <td><?= strlen($value->status) > 15 ? substr($value->status, 0, 15) . '...' : $value->status ?></td>
                                            <td>
                                                <?php if (!empty($value->image)) : ?>
                                                    <img style="height: 100px" src="<?= base_url('image_top_logo/' . $value->image) ?>" alt="Image">
                                                <?php endif; ?>
                                            </td>
                                            <!-- <td><?= $value->created_at ?></td> -->
                                            <td><?= $value->updated_at ?></td>
                                            <td class="table-action">
                                                <!-- Tombol Lihat Detail -->
                                                <button class="btn btn-sm text-primary" data-bs-toggle="modal" data-bs-target="#detailModal<?= $value->top_logo_id ?>">
                                                    <i class="mdi mdi-eye"></i>
                                                </button>

                                                <!-- Tombol Edit -->
                                                <a href="<?= site_url('top_logo/edit/' . $value->top_logo_id) ?>" class="action-icon"> 
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>

                                                <!-- Tombol Hapus -->
                                                <!-- <form action="<?= site_url('top_logo/delete/' . $value->top_logo_id) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
                                                    <button class="action-icon" style="background: none; border: none;">
                                                        <i class="mdi mdi-delete"></i>
                                                    </button>
                                                </form> -->
                                            </td>
                                        </tr>

                                        <!-- Modal Detail about -->
                                        <div class="modal fade" id="detailModal<?= $value->top_logo_id ?>" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="detailModalLabel">Detail About</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><strong>Status:</strong> <?= $value->status ?></p>
                                                        <p><strong>Created at:</strong> <?= $value->created_at ?></p>
                                                        <p><strong>Updated at:</strong> <?= $value->updated_at ?></p>
                                                        <?php if (!empty($value->image)) : ?>
                                                            <img src="<?= base_url('image_top_logo/' . $value->image) ?>" alt="Image" class="img-fluid">
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div> <!-- End table-responsive -->

                    </div> <!-- End card-body -->
                </div> <!-- End card -->
            </div> <!-- End col-12 -->
        </div> <!-- End row -->

    </div> <!-- End container-fluid -->
</section>
<?= $this->endSection(); ?>
