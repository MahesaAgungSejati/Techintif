<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Data Users | Katalog</title>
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
                            <li class="breadcrumb-item active">Users</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Users</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-4">
                                <a href="<?= site_url('users/new') ?>" class="btn btn-success mb-2 me-1">
                                    <i class="mdi mdi-plus-circle me-2"></i>
                                    Add User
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
                                                    <th>Image</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Role</th>
                                                    <th>Updated at</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($users as $key =>  $value) : ?>
                                                    <tr>
                                                        <td><?= $key + 1 ?></td>
                                                        <td>
                                                            <?php if (!empty($value->image)) : ?>
                                                                <img style="height: 100px" src="<?= base_url('image_users/' . $value->image) ?>" alt="Image">
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?= $value->name ?></td>
                                                        <td><?= $value->email ?></td>
                                                        <td>
                                                            <?php
                                                            $status = $value->role;
                                                            $badge_class = '';
                                                            $status_text = '';

                                                            switch ($status) {
                                                                case 'super_admin':
                                                                    $badge_class = 'bg-success';
                                                                    $status_text = 'Super Admin';
                                                                    break;
                                                                case 'dosen':
                                                                    $badge_class = 'bg-primary';
                                                                    $status_text = 'Dosen';
                                                                    break;
                                                                case 'mahasiswa':
                                                                    $badge_class = 'bg-primary';
                                                                    $status_text = 'Mahasiswa';
                                                                    break;
                                                            }
                                                            ?>
                                                            <span class="badge <?= $badge_class ?>">
                                                                <?= $status_text ?>
                                                            </span>
                                                        </td>
                                                        <td><?= $value->updated_at ?></td>
                                                        <td class="table-action">
                                                            <a href="<?= site_url('users/edit/' . $value->user_id) ?>" class="action-icon"> <i class="mdi mdi-pencil"></i></a>
                                                            <form action="<?= site_url('users/delete/' . $value->user_id) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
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
                </div>
            </div>

        </div>
</section>
<?= $this->endSection(); ?>