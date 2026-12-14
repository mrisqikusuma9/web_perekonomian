
const tempatBerita = document.getElementById("daftarBeritaPublik");

function tampilkanBeritaPublik() {
  const berita = ambilBerita();

  // Urutkan dari tanggal terbaru
  berita.sort((a, b) =>
    new Date(b.tanggal) - new Date(a.tanggal)
  );

  if (berita.length === 0) {
    tempatBerita.innerHTML = `
      <p class="empty-news">Belum ada berita yang diterbitkan.</p>
    `;
    return;
  }

  tempatBerita.innerHTML = berita.map(item => `
    <article class="news-card">
      <img src="${item.gambar}" alt="Gambar berita">

      <div class="news-content">
        <span class="news-category">${item.kategori}</span>
        <p class="news-date">${item.tanggal}</p>

        <h2>${item.judul}</h2>

        <p class="news-summary">
          ${item.isi.substring(0, 120)}...
        </p>

        <a href="detail-berita.html?id=${encodeURIComponent(item.id)}">
          Baca Selengkapnya →
        </a>
      </div>
    </article>
  `).join("");
}

tampilkanBeritaPublik();
