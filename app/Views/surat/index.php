<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Surat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef2f7;
        }
        .card {
            border-radius: 15px;
        }
        .header {
            background: linear-gradient(135deg, #198754, #20c997);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="col-md-6 mx-auto">

        <div class="card shadow">
            <div class="header text-center">
                <h4>📄 Layanan Surat Desa</h4>
                <small>Masukkan nama untuk membuat surat</small>
            </div>

            <div class="card-body">

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('/surat/buat'); ?>" method="post">

                    <div class="mb-3">
                        <label class="form-label">Nama Warga</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama..." required>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        📝 Buat Surat
                    </button>

                </form>

                <hr>

                <a href="<?= base_url('/upload'); ?>" class="btn btn-secondary w-100">
                    ⬅️ Kembali ke Upload
                </a>

            </div>
        </div>

    </div>
</div>

</body>
</html>