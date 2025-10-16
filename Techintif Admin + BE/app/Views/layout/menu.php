<li class="side-nav-title side-nav-item">Dashboard</li>

<li class="side-nav-item">
<li class="side-nav-item">
    <a href="<?= site_url('/') ?>" class="side-nav-link">
        <i class="uil-home-alt"></i>
        <span> Dashboard </span>
    </a>
</li>
</li>

<li class="side-nav-title side-nav-item">MENU</li>

<?php $userRole = session()->get('role'); ?>

<!-- Sidebar Navigation -->

<?php if ($userRole === 'super_admin' || $userRole === 'dosen' || $userRole === 'mahasiswa') : ?>
    <li class="side-nav-item">
        <a href="<?= site_url('projects-tabel') ?>" class="side-nav-link">
            <i class="uil-briefcase-alt"></i>
            <span> Project </span>
        </a>
    </li>
<?php endif; ?>

<?php if ($userRole === 'super_admin' || $userRole === 'dosen') : ?>

    <?php if ($userRole === 'super_admin') : ?>
    
    <li class="side-nav-item">
        <a href="<?= site_url('users-tabel') ?>" class="side-nav-link">
            <i class="uil-users-alt"></i>
            <span> Users </span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('testimoni-tabel') ?>" class="side-nav-link">
            <i class="uil-feedback"></i>
            <span> Testimoni </span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('about-tabel') ?>" class="side-nav-link">
        <i class="uil-info-circle"></i>
            <span> About </span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('categories-tabel') ?>" class="side-nav-link">
            <i class="uil-list-ul"></i>
            <span> Categories </span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('message-tabel') ?>" class="side-nav-link">
            <i class="uil-message"></i>
            <span> Message </span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('news-tabel') ?>" class="side-nav-link">
            <i class="uil-newspaper"></i>
            <span> News </span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('pricing-tabel') ?>" class="side-nav-link">
            <i class="uil-label-alt"></i>
            <span> Pricing </span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('service-tabel') ?>" class="side-nav-link">
            <i class="uil-wrench"></i>
            <span> Service </span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('slideshow-tabel') ?>" class="side-nav-link">
            <i class="uil-images"></i>
            <span> Slideshow </span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('logo-tabel') ?>" class="side-nav-link">
            <i class="uil-images"></i>
            <span> Logo Mitra</span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('top_logo-tabel') ?>" class="side-nav-link">
            <i class="uil-images"></i>
            <span> Logo Navbar</span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('service_logo-tabel') ?>" class="side-nav-link">
            <i class="uil-images"></i>
            <span> Logo Service</span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('business_logo-tabel') ?>" class="side-nav-link">
            <i class="uil-images"></i>
            <span> Logo Business</span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('framework_logo-tabel') ?>" class="side-nav-link">
            <i class="uil-images"></i>
            <span> Logo Framework</span>
        </a>
    </li>
    
    
<?php endif; ?>




<!-- 
    <li class="side-nav-item">
        <a href="<?= site_url('chatbot-tabel') ?>" class="side-nav-link">
            <i class="uil-chat"></i>
            <span> Chatbot </span>
        </a>
    </li>

    <li class="side-nav-item">
        <a href="<?= site_url('chatbot-test') ?>" class="side-nav-link">
            <i class="uil-robot"></i>
            <span> Testing Chat </span>
        </a>
    </li> -->
<?php endif; ?>

<!-- 
<li class="side-nav-title side-nav-item">TESTING</li> -->