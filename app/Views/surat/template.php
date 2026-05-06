<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Pengantar Beasiswa</title>

    <style>
        body {
            font-family: Times New Roman;
            font-size: 14px;
        }
        .kop {
            text-align: center;
            line-height: 1.5;
        }
        .judul {
            text-align: center;
            margin-top: 20px;
        }
        .isi {
            margin-top: 20px;
        }
        table {
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT -->
    <div class="kop">
        <h3>PEMERINTAH DESA CIMANGGIS</h3>
        <p>Kecamatan Bojonggede, Kabupaten Bogor</p>
        <hr>
    </div>

    <!-- JUDUL -->
    <div class="judul">
        <h4><u>SURAT PENGANTAR BEASISWA</u></h4>
        <p>Nomor: <?= rand(100,999); ?>/SK/DS-CMG/<?= date('Y'); ?></p>
    </div>

    <!-- ISI -->
    <div class="isi">
        <p>Yang bertanda tangan di bawah ini, Kepala Desa Cimanggis, menerangkan bahwa:</p>

        <table>
            <tr>
                <td width="150">Nama</td>
                <td>: <?= $data['nama']; ?></td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>: <?= $data['nik']; ?></td>
            </tr>

        </table>

        <p style="margin-top: 15px;">
            Berdasarkan data yang ada, yang bersangkutan benar merupakan warga Desa Cimanggis dan
            saat ini mengajukan permohonan untuk mendapatkan bantuan <b>beasiswa pendidikan</b>.
        </p>

        <p>
            Surat pengantar ini dibuat sebagai salah satu persyaratan administrasi dalam pengajuan
            beasiswa, dan agar dapat digunakan sebagaimana mestinya.
        </p>
    </div>

    <!-- PENUTUP -->
    <div style="margin-top: 40px; text-align: right;">
        <p>Cimanggis, <?= date('d F Y'); ?></p>
        <p>Kepala Desa Cimanggis</p>

        <br><br><br>

        <p><b>(_____________________)</b></p>
    </div>

</body>
</html>