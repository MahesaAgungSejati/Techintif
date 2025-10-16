<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data Pricing | Katalog</title>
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
                            <li class="breadcrumb-item active">Pricing</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Pricing</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-4">
                                <a href="<?= site_url('pricing/new') ?>" class="btn btn-success mb-2 me-1">
                                    <i class="mdi mdi-plus-circle me-2"></i>
                                    Add Pricing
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
                                                    <th>Name</th>
                                                    <th>Price</th>
                                                    <th>Feature 1</th>
                                                    <th>Feature 2</th>
                                                    <th>Feature 3</th>
                                                    <th>Feature 4</th>
                                                    <th>Feature 5</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($pricing as $key =>  $value) : ?>
                                                    <tr>
                                                        <td><?= $key + 1 ?></td>
                                                        <td><?= $value->name ?></td>
                                                        <td><?= $value->price ?></td>
                                                        <td><?= strlen($value->feature_1) > 10 ? substr($value->feature_1, 0, 10) . '...' : $value->feature_1 ?></td>
                                                        <td><?= strlen($value->feature_2) > 10 ? substr($value->feature_2, 0, 10) . '...' : $value->feature_2 ?></td>
                                                        <td><?= strlen($value->feature_3) > 10 ? substr($value->feature_3, 0, 10) . '...' : $value->feature_3 ?></td>
                                                        <td><?= strlen($value->feature_4) > 10 ? substr($value->feature_4, 0, 10) . '...' : $value->feature_4 ?></td>
                                                        <td><?= strlen($value->feature_5) > 10 ? substr($value->feature_5, 0, 10) . '...' : $value->feature_5 ?></td>
                                                        <td class="table-action">
                                                    <!-- Tombol Lihat Detail -->
                                                    <a href="#" class="action-icon text-info" data-bs-toggle="modal" data-bs-target="#detailModal<?= $value->pricing_id ?>">
                                                        <i class="mdi mdi-eye"></i>
                                                    </a>

                                                    <!-- Tombol Edit -->
                                                    <a href="<?= site_url('pricing/edit/' . $value->pricing_id) ?>" class="action-icon"> 
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>

                                                    <!-- Tombol Delete -->
                                                    <form action="<?= site_url('pricing/delete/' . $value->pricing_id) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
                                                        <button class="action-icon" style="background: none; border: none;">
                                                            <i class="mdi mdi-delete"></i>
                                                        </button>
                                                    </form>
                                                </td>

                                                </tr>
                                                <!-- Modal Detail -->
                                                    <div class="modal fade" id="detailModal<?= $value->pricing_id ?>" tabindex="-1" aria-labelledby="modalLabel<?= $value->pricing_id ?>" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="modalLabel<?= $value->pricing_id ?>">Detail Pricing</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p><strong>Name:</strong> <?= $value->name ?></p>
                                                                    <p><strong>Price:</strong> Rp <?= number_format($value->price, 0, ',', '.') ?></p>
                                                                    <?php if ($value->feature_1): ?><p><strong>Feature 1:</strong> <?= $value->feature_1 ?></p><?php endif; ?>
                                                                    <?php if ($value->feature_2): ?><p><strong>Feature 2:</strong> <?= $value->feature_2 ?></p><?php endif; ?>
                                                                    <?php if ($value->feature_3): ?><p><strong>Feature 3:</strong> <?= $value->feature_3 ?></p><?php endif; ?>
                                                                    <?php if ($value->feature_4): ?><p><strong>Feature 4:</strong> <?= $value->feature_4 ?></p><?php endif; ?>
                                                                    <?php if ($value->feature_5): ?><p><strong>Feature 5:</strong> <?= $value->feature_5 ?></p><?php endif; ?>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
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
</section>
<?= $this->endSection(); ?>