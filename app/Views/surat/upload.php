<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Data Warga</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .card {
            border-radius: 15px;
        }
        .header {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px;
        }
        .btn-custom {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="col-md-6 mx-auto">

        <div class="card shadow">
            <div class="header text-center">
                <h4>📂 Upload Data Warga</h4>
                <small>Upload file CSV untuk membuat surat otomatis</small>
            </div>

            <div class="card-body">

                <!-- ALERT -->
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= session()->getFlashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <!-- FORM UPLOAD -->
                <form action="<?= base_url('/import-excel'); ?>" method="post" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label class="form-label">Pilih File CSV</label>
                        <input type="file" name="file_excel" class="form-control" required>
                        <small class="text-muted">Format: .csv</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-custom">
                        🚀 Upload Data
                    </button>
                </form>

                <hr>

                <!-- LINK KE BUAT SURAT -->
                <div class="text-center">
                    <a href="<?= base_url('/surat'); ?>" class="btn btn-success w-100 btn-custom">
                        ✉️ Buat Surat
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>