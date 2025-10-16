<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?>
<title>Chatbot Test | Non-API</title>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <div class="container mt-5">
        <h2 class="text-center">Chatbot Test (Non-API)</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <!-- Form input -->
                <form action="<?= site_url('chatbot-ask-non-api') ?>" method="post">
                    <div class="form-group">
                        <label for="keyword">Enter Keyword</label>
                        <input type="text" name="keyword" id="keyword" class="form-control" placeholder="Type your keyword here..." required>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Ask Chatbot</button>
                </form>

                <!-- Display response -->
                <div class="mt-4">
                    <?php if (isset($error) && $error): ?>
                        <div class="alert alert-danger"><?= esc($error) ?></div>
                    <?php endif; ?>

                    <?php if (isset($response) && $response): ?>
                        <div class="alert alert-success"><strong>Bot:</strong> <?= esc($response) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection(); ?>
