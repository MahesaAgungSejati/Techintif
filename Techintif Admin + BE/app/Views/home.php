<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Dashboard | Katalog</title>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <form class="d-flex">
                            <div class="input-group">
                                <input type="text" class="form-control form-control-light" id="dash-daterange">
                                <span class="input-group-text bg-primary border-primary text-white">
                                    <i class="mdi mdi-calendar-range font-13"></i>
                                </span>
                            </div>
                            <a href="javascript: void(0);" class="btn btn-primary ms-2">
                                <i class="mdi mdi-autorenew"></i>
                            </a>
                            <a href="javascript: void(0);" class="btn btn-primary ms-1">
                                <i class="mdi mdi-filter-variant"></i>
                            </a>
                        </form>
                    </div>
                    <h4 class="page-title">Dashboard</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card widget-inline">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <div class="col-sm-6 col-xl-3">
                                <div class="card shadow-none m-0">
                                    <div class="card-body text-center">
                                        <i class="dripicons-briefcase text-muted" style="font-size: 24px;"></i>
                                        <h3><span><?= countData('projects') ?></span></h3>
                                        <p class="text-muted font-15 mb-0">Total Projects</p>
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-sm-6 col-xl-3">
                                <div class="card shadow-none m-0 border-start">
                                    <div class="card-body text-center">
                                        <i class="dripicons-checklist text-muted" style="font-size: 24px;"></i>
                                        <h3><span><?= countData('categories') ?></span></h3>
                                        <p class="text-muted font-15 mb-0">Total Categories</p>
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-sm-6 col-xl-3">
                                <div class="card shadow-none m-0 border-start">
                                    <div class="card-body text-center">
                                        <i class="dripicons-mail text-muted" style="font-size: 24px;"></i>
                                        <h3><span><?= countData('message') ?></span></h3>
                                        <p class="text-muted font-15 mb-0">Total Message</p>
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-sm-6 col-xl-3">
                                <div class="card shadow-none m-0 border-start">
                                    <div class="card-body text-center">
                                        <i class="dripicons-article text-muted" style="font-size: 24px;"></i>
                                        <h3><span><?= countData('news') ?></span></h3>
                                        <p class="text-muted font-15 mb-0">Total News</p>
                                    </div>
                                </div>
                            </div>
                
                        </div> <!-- end row -->
                    </div>
                </div> <!-- end card-box-->
            </div> <!-- end col-->     
    </div>

    <div class="row">
            <div class="col-12">
                <div class="card widget-inline">
                    <div class="card-body p-0">
                        <div class="row g-0">
                            <div class="col-sm-6 col-xl-3">
                                <div class="card shadow-none m-0">
                                    <div class="card-body text-center">
                                        <i class="dripicons-user-group text-muted" style="font-size: 24px;"></i>
                                        <h3><span><?= countData('users') ?></span></h3>
                                        <p class="text-muted font-15 mb-0">Total User</p>
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-sm-6 col-xl-3">
                                <div class="card shadow-none m-0 border-start">
                                    <div class="card-body text-center">
                                        <i class="dripicons-photo-group text-muted" style="font-size: 24px;"></i>
                                        <h3><span><?= countData('slideshow') ?></span></h3>
                                        <p class="text-muted font-15 mb-0">Total Slideshow</p>
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-sm-6 col-xl-3">
                                <div class="card shadow-none m-0 border-start">
                                    <div class="card-body text-center">
                                        <i class="dripicons-brush text-muted" style="font-size: 24px;"></i>
                                        <h3><span><?= countData('logo') ?></span></h3>
                                        <p class="text-muted font-15 mb-0">Total Logo</p>
                                    </div>
                                </div>
                            </div>
                
                            <div class="col-sm-6 col-xl-3">
                                <div class="card shadow-none m-0 border-start">
                                    <div class="card-body text-center">
                                        <i class="dripicons-tags text-muted" style="font-size: 24px;"></i>
                                        <h3><span><?= countData('pricing') ?></span></h3>
                                        <p class="text-muted font-15 mb-0">Total Pricing</p>
                                    </div>
                                </div>
                            </div>
                
                        </div> <!-- end row -->
                    </div>
                </div> <!-- end card-box-->
            </div> <!-- end col-->     

            <div class="col-sm-6 col-xl-3">
                                <div class="card shadow-none m-0 border-start">
                                    <div class="card-body text-center">
                                        <i class="dripicons-gear text-muted" style="font-size: 24px;"></i>
                                        <h3><span><?= countData('service') ?></span></h3>
                                        <p class="text-muted font-15 mb-0">Total Service</p>
                                    </div>
                                </div>
                            </div>

            <div class="col-sm-6 col-xl-3 mb-2">
                                <div class="card shadow-none m-0 border-start">
                                    <div class="card-body text-center">
                                        <i class="dripicons-heart text-muted" style="font-size: 24px;"></i>
                                        <h3><span><?= countData('testimoni') ?></span></h3>
                                        <p class="text-muted font-15 mb-0">Total Testimoni</p>
                                    </div>
                                </div>
                            </div>
    </div>

</section>
<?= $this->endSection(); ?>