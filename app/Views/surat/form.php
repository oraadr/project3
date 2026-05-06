<!DOCTYPE html>
<html>
<head>
    <title>Buat Surat</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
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

            <!-- HEADER -->
            <div class="header text-center">
                <h4>📄 Layanan Surat Desa</h4>
                <p class="mb-0">Masukkan nama untuk membuat surat otomatis</p>
            </div>

            <!-- BODY -->
            <div class="card-body">

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="/surat/generate">

                    <div class="mb-3">
                        <label class="form-label">Nama Warga</label>
                        <input 
                            type="text" 
                            name="nama" 
                            class="form-control" 
                            placeholder="Masukkan nama..." 
                            required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-custom">
                        🚀 Buat Surat
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>