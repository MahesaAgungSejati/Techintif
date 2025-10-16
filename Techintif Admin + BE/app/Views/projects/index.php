<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data Projects | Katalog</title>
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
                            <li class="breadcrumb-item active">Projects</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Projects</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-4">
                                <a href="<?= site_url('projects/new') ?>" class="btn btn-success mb-2 me-1">
                                    <i class="mdi mdi-plus-circle me-2"></i>
                                    Add Projects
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
                                                    <th>Category</th>
                                                    <th>Title</th>
                                                    <th>Description</th>
                                                    <th>Image</th>
                                                    <th>Link</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($projects as $key => $value) : ?>
                                                <tr>
                                                    <td><?= $key + 1 ?></td>
                                                    <td><?= $value->category_name ?></td> <!-- Nama Kategori -->
                                                    <td><?= $value->title ?></td>
                                                    <td><?= strlen($value->description) > 25 ? substr($value->description, 0, 25) . '...' : $value->description ?></td>
                                                    <td>
                                                        <?php if (!empty($value->image)) : ?>
                                                            <img style="height: 75px" src="<?= base_url('image_projects/' . $value->image) ?>" alt="Image">
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($value->link)) : ?>
                                                            <a href="<?= $value->link ?>" target="_blank" rel="noopener noreferrer"><?= $value->link ?></a>
                                                        <?php else : ?>
                                                            -
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="table-action">
                                                        <button class="btn btn-sm text-primary" data-bs-toggle="modal" data-bs-target="#detailModal<?= $value->project_id ?>">
                                                            <i class="mdi mdi-eye"></i>
                                                        </button>
                                                        <a href="<?= site_url('projects/edit/' . $value->project_id) ?>" class="action-icon"> <i class="mdi mdi-pencil"></i></a>
                                                        <form action="<?= site_url('projects/delete/' . $value->project_id) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
                                                            <button class="action-icon" style="background: none; border: none;">
                                                                <i class="mdi mdi-delete"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                 <!-- Modal Detail about -->
                                                    <div class="modal fade" id="detailModal<?= $value->project_id ?>" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="detailModalLabel">Detail About</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p><strong>Category:</strong> <?= $value->category_name ?></p>
                                                                    <p><strong>Title:</strong> <?= $value->title ?></p>
                                                                    <p><strong>Description:</strong> <?= $value->description ?></p>
                                                                    <p><strong>Link:</strong> <?= $value->link ?></p>
                                                                    <p><strong>Created at:</strong> <?= $value->created_at ?></p>
                                                                    <p><strong>Updated at:</strong> <?= $value->updated_at ?></p>
                                                                    <?php if (!empty($value->image)) : ?>
                                                                        <img src="<?= base_url('image_projects/' . $value->image) ?>" alt="Image" class="img-fluid">
                                                                    <?php endif; ?>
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