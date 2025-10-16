<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Add Pricing | Katalog</title>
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
                            <li class="breadcrumb-item"><a href="#">Pricing</a></li>
                            <li class="breadcrumb-item active">Add</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Add Pricing</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-4">
                                <a href="<?= site_url('pricing-tabel') ?>" class="btn btn-success mb-2 me-1">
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
                                        <form action="<?= site_url('pricing/create') ?>" method="post" enctype="multipart/form-data" autocomplete="off">
                                            <!--csrf disini kalau ditambahkan-->
                                            <div class="mb-3">
                                                <label for="simpleinput" class="form-label">Name </label>
                                                <input type="text" id="simpleinput" class="form-control" id="name" name="name" placeholder="Name" required="">
                                            </div>

                                            <div class="mb-3">
                                                <label for="example-number" class="form-label">Price</label>
                                                <input class="form-control" id="example-number" type="number" name="price" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="simpleinput" class="form-label">Feature 1</label>
                                                <input type="text" id="simpleinput" class="form-control" name="feature_1">
                                            </div>

                                            <div class="mb-3">
                                                <label for="simpleinput" class="form-label">Feature 2</label>
                                                <input type="text" id="simpleinput" class="form-control" name="feature_2">
                                            </div>

                                            <div class="mb-3">
                                                <label for="simpleinput" class="form-label">Feature 3</label>
                                                <input type="text" id="simpleinput" class="form-control" name="feature_3">
                                            </div>

                                            <div class="mb-3">
                                                <label for="simpleinput" class="form-label">Feature 4</label>
                                                <input type="text" id="simpleinput" class="form-control" name="feature_4">
                                            </div>

                                            <div class="mb-3">
                                                <label for="simpleinput" class="form-label">Feature 5</label>
                                                <input type="text" id="simpleinput" class="form-control" name="feature_5">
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