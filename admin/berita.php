
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Berita - Admin</title>
  <link rel="stylesheet" href="../css/berita.css">
  
</head>
<body>

  <main class="admin-container">
    <h1>Kelola Berita</h1>
    <p>Tambah dan kelola berita Bagian Perekonomian.</p>

    <form id="formBerita">
      <input type="hidden" id="beritaId">

      <label>Judul Berita</label>
      <input type="text" id="judul" required
             placeholder="Masukkan judul berita">

      <label>Kategori</label>
      <select id="kategori" required>
        <option value="">Pilih kategori</option>
        <option value="Kegiatan">Kegiatan</option>
        <option value="Informasi">Informasi</option>
        <option value="Pengumuman">Pengumuman</option>
      </select>

      <label>Tanggal</label>
      <input type="date" id="tanggal" required>

      <label>Gambar Berita</label>
      <input type="file" id="gambar" accept="image/*">
      <small id="statusGambar">Pilih gambar untuk berita.</small>

      <label>Isi Berita</label>
      <textarea id="isi" rows="8" required
                placeholder="Tuliskan isi berita..."></textarea>

      <div class="form-actions">
        <button type="submit" id="tombolSimpan">
          Simpan Berita
        </button>
        <button type="button" id="tombolBatal" hidden>
          Batal Edit
        </button>
      </div>
    </form>

    <hr>

    <h2>Daftar Berita</h2>
    <div id="daftarBerita"></div>
  </main>

  <script src="../js/data-berita.js"></script>
  <script src="../js/admin-berita.js"></script>
</body>
</html>
