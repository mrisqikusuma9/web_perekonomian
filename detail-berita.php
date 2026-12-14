
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Berita</title>
  <link rel="stylesheet" href="css/berita.css">
</head>
<body>
  <main class="news-container">
    <a href="berita.html">← Kembali ke Berita</a>
    <article id="detailBerita"></article>
  </main>

  <script src="js/data-berita.js"></script>
  <script>
    const id = new URLSearchParams(location.search).get("id");
    const berita = ambilBerita().find(item => item.id === id);
    const tempat = document.getElementById("detailBerita");

    if (!berita) {
      tempat.textContent = "Berita tidak ditemukan.";
    } else {
      const gambar = document.createElement("img");
      gambar.src = berita.gambar;
      gambar.alt = "Gambar berita";
      gambar.style.width = "100%";
      gambar.style.maxHeight = "450px";
      gambar.style.objectFit = "cover";

      const kategori = document.createElement("p");
      kategori.textContent = berita.kategori + " | " + berita.tanggal;

      const judul = document.createElement("h1");
      judul.textContent = berita.judul;

      const isi = document.createElement("p");
      isi.textContent = berita.isi;
      isi.style.whiteSpace = "pre-line";
      isi.style.lineHeight = "1.8";

      tempat.append(gambar, kategori, judul, isi);
    }
  </script>
</body>
</html>
