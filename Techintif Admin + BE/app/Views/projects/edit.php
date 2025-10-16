<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Update Projects | Katalog</title>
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
                            <li class="breadcrumb-item"><a href="#">Projects</a></li>
                            <li class="breadcrumb-item active">Update</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Update Projects</h4>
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
                                <a href="<?= site_url('projects-tabel') ?>" class="btn btn-success mb-2 me-1">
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
                                        <form action="<?= site_url('projects/update/' . $projects->project_id) ?>" method="post" autocomplete="off" enctype="multipart/form-data">
                                            <!--csrf disini kalau ditambahkan-->

                                            <!-- Field untuk Category ID -->
                                            <div class="mb-3">
                                                <label for="example-select" class="form-label">Category</label>
                                                <select class="form-select" id="example-select" name="category_id" required>
                                                    <option value="" hidden></option>
                                                    <?php foreach ($categories as $key => $value) : ?>
                                                        <option value="<?= $value->category_id ?>" <?= $projects->category_id == $value->category_id ? 'selected' : '' ?>>
                                                            <?= $value->name ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <!-- Field untuk Title -->
                                            <div class="mb-3">
                                                <label for="title" class="form-label">Title</label>
                                                <input type="text" id="title" class="form-control" name="title" 
                                                    value="<?= $projects->title ?>" placeholder="Enter Project Title">
                                            </div>

                                            <!-- Field untuk Description -->
                                            <div class="mb-3">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea id="description" class="form-control" name="description" 
                                                        rows="4" placeholder="Enter Project Description"><?= $projects->description ?></textarea>
                                            </div>

                                            <!-- Field untuk Image -->
                                            <div class="mb-3">
                                                <label for="example-fileinput" class="form-label">Image</label>
                                                <input type="file" id="example-fileinput" class="form-control" name="image">
                                            </div>

                                            <!-- Field untuk Link -->
                                            <div class="mb-3">
                                                <label for="link" class="form-label">Link</label>
                                                <input type="url" id="link" class="form-control" name="link" 
                                                    value="<?= $projects->link ?>" placeholder="Enter Project Link">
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