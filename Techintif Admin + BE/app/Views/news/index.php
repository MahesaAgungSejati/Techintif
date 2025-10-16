<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data News | Katalog</title>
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
                            <li class="breadcrumb-item active">News</li>
                        </ol>
                    </div>
                    <h4 class="page-title">News</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                    <div class="row mb-2">
                            <div class="col-sm-4">
                                <a href="<?= site_url('news/new') ?>" class="btn btn-success mb-2 me-1">
                                    <i class="mdi mdi-plus-circle me-2"></i>
                                    Add News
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
                            <table id="selection-datatable" class="table dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <!-- <th>Content</th> -->
                                        <th>Image</th>
                                        <th>Created at</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($news as $key => $value) : ?>
                                        <tr>
                                            <td><?= $key + 1 ?></td>
                                            <td><?= strlen($value->title) > 10 ? substr($value->title, 0, 10) . '...' : $value->title ?></td>
                                            <td><?= $value->description ?></td>
                                            <!-- <td><?= strlen($value->content) > 10 ? substr($value->content, 0, 10) . '...' : $value->content ?></td> -->
                                            <td>
                                                <?php if (!empty($value->image)) : ?>
                                                    <img style="height: 100px" src="<?= base_url('image_news/' . $value->image) ?>" alt="Image">
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $value->created_at ?></td>
                                            <!-- <td><?= $value->updated_at ?></td> -->
                                            <td class="table-action">
                                                <a href="#" class="action-icon" data-bs-toggle="modal" data-bs-target="#detailModal" onclick="showDetail(<?= htmlspecialchars(json_encode($value), ENT_QUOTES, 'UTF-8') ?>)"> <i class="mdi mdi-eye"></i></a>
                                                <a href="<?= site_url('news/edit/' . $value->news_id) ?>" class="action-icon"> <i class="mdi mdi-pencil"></i></a>
                                                <form action="<?= site_url('news/delete/' . $value->news_id) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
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
                        <p><strong>Description:</strong> <span id="detailDescription"></span></p>
                        <p><strong>Created at:</strong> <span id="detailCreated"></span></p>
                        <p><strong>Updated at:</strong> <span id="detailUpdated"></span></p>
                        <p><strong>Content:</strong> <span id="detailContent"></span></p>
                        <p><strong>Image:</strong> <br> <img id="detailImage" style="width: 100%; height: auto;"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function showDetail(news) {
        document.getElementById('detailTitle').innerText = news.title;
        document.getElementById('detailDescription').innerText = news.description;
        document.getElementById('detailCreated').innerText = news.created_at;
        document.getElementById('detailUpdated').innerText = news.updated_at;
        document.getElementById('detailContent').innerHTML = news.content; // Menggunakan innerHTML agar HTML dari CKEditor tetap berfungsi
        document.getElementById('detailImage').src = "<?= base_url('image_news/') ?>" + news.image;
    }
</script>

<?= $this->endSection(); ?>
