<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Add News | Katalog</title>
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
                            <li class="breadcrumb-item"><a href="#">News</a></li>
                            <li class="breadcrumb-item active">Add</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Add News</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-4">
                                <a href="<?= site_url('news-tabel') ?>" class="btn btn-success mb-2 me-1">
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
                                        <form action="<?= site_url('news/create') ?>" method="post" enctype="multipart/form-data" autocomplete="off">
                                            <?= csrf_field(); ?>

                                            <div class="mb-3">
                                                <label for="title" class="form-label">Title</label>
                                                <input type="text" id="title" class="form-control" name="title" placeholder="Title" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea class="form-control" id="description" rows="5" name="description" required></textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label for="content-editor" class="form-label">Content</label>
                                                <!-- CKEditor editor will replace this textarea -->
                                                <textarea class="form-control" id="content-editor" name="content" rows="5"></textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label for="image" class="form-label">Image</label>
                                                <input type="file" id="image" class="form-control" name="image" accept="image/*" required>
                                            </div>

                                            <div>
                                                <button type="submit" class="btn btn-success"><i class="mdi mdi-send"></i> Save</button>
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

        <!-- CKEditor 5 Classic -->
        <script src="https://cdn.ckeditor.com/ckeditor5/38.1.1/classic/ckeditor.js"></script>
        <script>
            ClassicEditor
                .create(document.querySelector('#content-editor'))
                .then(editor => {
                    document.querySelector('form').addEventListener('submit', function(event) {
                        // Make sure the content is saved to the form field before submitting
                        document.querySelector('#content-editor').value = editor.getData();
                    });
                })
                .catch(error => {
                    console.error('CKEditor error:', error);
                });
        </script>
</section>
<?= $this->endSection(); ?>
