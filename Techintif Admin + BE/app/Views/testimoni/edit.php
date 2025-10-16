<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Update Testimoni | Katalog</title>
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
                            <li class="breadcrumb-item"><a href="#">Menu</a></li>
                            <li class="breadcrumb-item"><a href="#">Testimoni</a></li>
                            <li class="breadcrumb-item active">Update</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Update Testimoni</h4>
                </div>
            </div>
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

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-4">
                                <a href="<?= site_url('testimoni-tabel') ?>" class="btn btn-success mb-2 me-1">
                                    <i class="mdi mdi-arrow-left"></i>
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <div id="products-datatable_wrapper" class="dataTables_wrapper dt-bootstrap">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6"></div>
                                    <div class="col-sm-12 col-md-6"></div>
                                </div>
                                <div class="row">
                                    <div class="table-responsive">
                                        <form action="<?= site_url('testimoni/update/' . $testimoni->testimoni_id) ?>" method="post" autocomplete="off" enctype="multipart/form-data">
                                            <!--csrf disini kalau ditambahkan-->
                                            <div class="mb-3">
                                                <label for="simpleinput" class="form-label">Name</label>
                                                <input type="text" id="simpleinput" class="form-control" name="name" value="<?= $testimoni->name ?>" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="example-textarea" class="form-label">Position</label>
                                                <input type="text" id="simpleinput" class="form-control" name="position" value="<?= $testimoni->position ?>" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="example-textarea" class="form-label">Testimoni</label>
                                                <input type="text" id="simpleinput" class="form-control" name="testimoni" value="<?= $testimoni->testimoni ?>" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="example-fileinput" class="form-label">Image</label>
                                                <input type="file" id="example-fileinput" class="form-control" name="image">
                                            </div>

                                            <div>
                                                <button type="submit" class="btn btn-success"><i class="mdi mdi-send"></i>Save</button>
                                                <button type="reset" class="btn btn-secondary">Reset</button>
                                            </div>
                                        </form>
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