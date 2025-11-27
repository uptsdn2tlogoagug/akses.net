<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pramuka SDN 2 Tlogoagung</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f1ea; margin: 0; padding: 20px; color: #333; }
        .header { background-color: #5c4033; color: white; padding: 20px; text-align: center; border-radius: 8px; margin-bottom: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .container { max-width: 1000px; margin: auto; }
        
        /* Gaya Form & Card */
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 25px; }
        h2 { color: #5c4033; border-bottom: 3px solid #ff6600; padding-bottom: 10px; margin-top: 0; font-size: 1.5rem; }
        
        label { display: block; margin: 15px 0 5px; font-weight: 600; color: #444; }
        input[type="text"], input[type="date"], input[type="number"], textarea, input[type="file"] { 
            width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 14px; 
        }
        input:focus, textarea:focus { border-color: #ff6600; outline: none; }
        
        /* Layout Input Berjejer */
        .row-input { display: flex; gap: 20px; }
        .col-input { flex: 1; }

        /* Tombol */
        .btn-simpan { background-color: #ff6600; color: white; padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; width: 100%; font-weight: bold; margin-top: 10px; transition: 0.3s; }
        .btn-simpan:hover { background-color: #e65c00; }
        
        .btn-hapus { background-color: #ffebee; color: #c62828; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 13px; display: inline-block; border: 1px solid #ffcdd2; font-weight: bold; }
        .btn-hapus:hover { background-color: #ef9a9a; color: white; }

        /* Gaya Tabel */
        table { width: 100%; border-collapse: separate; border-spacing: 0; background: white; border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; vertical-align: top; }
        th { background-color: #5c4033; color: white; font-weight: 600; text-transform: uppercase; font-size: 0.9rem; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #fffbf7; }
        
        /* Foto Preview */
        img.preview { width: 100px; height: 100px; object-fit: cover; border-radius: 6px; border: 2px solid #ddd; }

        /* Styling Text Data */
        .kegiatan-title { font-size: 1.1rem; color: #222; font-weight: bold; margin-bottom: 5px; display: block; }
        .kegiatan-desc { color: #555; font-size: 0.95rem; line-height: 1.5; margin-bottom: 8px; display: block; }
        .pembina-badge { display: inline-block; background: #e0f2f1; color: #00695c; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; font-weight: 600; }
        
        .stat-box { font-size: 0.9rem; margin-bottom: 3px; }
        .text-hadir { color: #2e7d32; font-weight: 700; }
        .text-ijin { color: #c62828; font-weight: 700; }
        .list-ijin { font-size: 0.85rem; color: #666; font-style: italic; background: #f5f5f5; padding: 5px; border-radius: 4px; margin-top: 5px; }

        @media (max-width: 768px) {
            .row-input { flex-direction: column; gap: 0; }
            table, thead, tbody, th, td, tr { display: block; }
            th { display: none; }
            td { border-bottom: 1px solid #ddd; position: relative; padding-left: 50%; }
            td:before { position: absolute; left: 15px; width: 45%; font-weight: bold; content: attr(data-label); }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>⚜️ Laporan Kegiatan Ekstrakurikuler Pramuka</h1>
        <h3>SD Negeri 2 Tlogoagung</h3>
    </div>

    <?php
    // HAPUS
    if (isset($_GET['hapus'])) {
        $id = $_GET['hapus'];
        $q = mysqli_query($koneksi, "SELECT foto FROM kegiatan WHERE id='$id'");
        $f = mysqli_fetch_array($q);
        if (file_exists("foto_kegiatan/".$f['foto'])) unlink("foto_kegiatan/".$f['foto']);
        
        mysqli_query($koneksi, "DELETE FROM kegiatan WHERE id='$id'");
        echo "<script>alert('Data terhapus!'); window.location='index.php';</script>";
    }

    // SIMPAN
    if (isset($_POST['simpan'])) {
        $tgl     = $_POST['tanggal'];
        $nama    = $_POST['nama'];
        $pembina = $_POST['pembina']; // DATA BARU
        $desk    = $_POST['deskripsi'];
        $hadir   = $_POST['jumlah_hadir'];
        $ijin    = $_POST['jumlah_ijin'];
        $nm_ijin = $_POST['nama_ijin'];
        
        $foto = rand(1,999).'_'.$_FILES['foto']['name'];
        $tmp  = $_FILES['foto']['tmp_name'];
        
        if (move_uploaded_file($tmp, "foto_kegiatan/".$foto)) {
            $sql = "INSERT INTO kegiatan (tanggal, nama_kegiatan, pembina, deskripsi, jumlah_siswa, jumlah_ijin, nama_ijin, foto) 
                    VALUES ('$tgl', '$nama', '$pembina', '$desk', '$hadir', '$ijin', '$nm_ijin', '$foto')";
            mysqli_query($koneksi, $sql);
            echo "<script>alert('Laporan Tersimpan!'); window.location='index.php';</script>";
        }
    }
    ?>

    <div class="card">
        <h2>📝 Input Laporan Baru</h2>
        <form method="post" enctype="multipart/form-data">
            
            <div class="row-input">
                <div class="col-input">
                    <label>📅 Tanggal Kegiatan:</label>
                    <input type="date" name="tanggal" required>
                </div>
                <div class="col-input">
                    <label>⚜️ Nama Kegiatan:</label>
                    <input type="text" name="nama" placeholder="Contoh: Latihan Baris Berbaris" required>
                </div>
            </div>

            <label>👮 Pembina yang Mengajar:</label>
            <input type="text" name="pembina" placeholder="Contoh: Kak Budi, Kak Siti" required>

            <label>📝 Deskripsi Kegiatan:</label>
            <textarea name="deskripsi" rows="3" placeholder="Jelaskan detail kegiatan..." required></textarea>

            <div class="row-input">
                <div class="col-input">
                    <label>✅ Jumlah Hadir:</label>
                    <input type="number" name="jumlah_hadir" placeholder="0" required>
                </div>
                <div class="col-input">
                    <label>🤒 Jumlah Ijin/Sakit:</label>
                    <input type="number" name="jumlah_ijin" placeholder="0">
                </div>
            </div>

            <label>📋 Nama Siswa Ijin (Opsional):</label>
            <textarea name="nama_ijin" rows="2" placeholder="Sebutkan nama siswa yang tidak hadir..."></textarea>

            <label>📷 Foto Dokumentasi:</label>
            <input type="file" name="foto" required>

            <button type="submit" name="simpan" class="btn-simpan">SIMPAN LAPORAN</button>
        </form>
    </div>

    <div class="card">
        <h2>📚 Arsip Laporan</h2>
        <table>
            <thead>
                <tr>
                    <th width="12%">Tanggal</th>
                    <th>Detail Kegiatan</th>
                    <th width="22%">Presensi</th>
                    <th width="15%">Dokumentasi</th>
                    <th width="8%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $data = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY tanggal DESC");
                if (mysqli_num_rows($data) > 0) {
                    while ($row = mysqli_fetch_array($data)) {
                ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                        <td>
                            <span class="kegiatan-title"><?php echo $row['nama_kegiatan']; ?></span>
                            <span class="kegiatan-desc"><?php echo $row['deskripsi']; ?></span>
                            <div class="pembina-badge">
                                👮 Pembina: <?php echo $row['pembina']; ?>
                            </div>
                        </td>
                        <td>
                            <div class="stat-box">✅ Hadir: <span class="text-hadir"><?php echo $row['jumlah_siswa']; ?></span></div>
                            <div class="stat-box">🤒 Ijin: <span class="text-ijin"><?php echo $row['jumlah_ijin']; ?></span></div>
                            
                            <?php if(!empty($row['nama_ijin'])): ?>
                                <div class="list-ijin">
                                    Ket: <?php echo $row['nama_ijin']; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <img src="foto_kegiatan/<?php echo $row['foto']; ?>" class="preview" alt="Foto Kegiatan">
                        </td>
                        <td style="text-align: center;">
                            <a href="index.php?hapus=<?php echo $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus data ini?')">HAPUS</a>
                        </td>
                    </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; padding:30px;'>Belum ada data laporan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>