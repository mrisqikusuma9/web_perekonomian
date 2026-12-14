
document.addEventListener("DOMContentLoaded", function () {

  // Tanggal hari ini
  const tanggal = new Date();

  document.getElementById("tanggalHariIni").textContent =
    tanggal.toLocaleDateString("id-ID", {
      day: "numeric",
      month: "long",
      year: "numeric"
    });

  // Ambil data berita
  const berita = typeof ambilBerita === "function"
    ? ambilBerita()
    : [];

  document.getElementById("totalBerita").textContent =
    berita.length;

  // Data lain akan terhubung setelah fitur dibuat
  const kegiatan =
    JSON.parse(localStorage.getItem("data_kegiatan")) || [];

  const data =
    JSON.parse(localStorage.getItem("data_informasi")) || [];

  const pegawai =
    JSON.parse(localStorage.getItem("data_pegawai")) || [];

  document.getElementById("totalKegiatan").textContent =
    kegiatan.length;

  document.getElementById("totalData").textContent =
    data.length;

  document.getElementById("totalPegawai").textContent =
    pegawai.length;

  // Berita terbaru
  const tempatBerita = document.getElementById("beritaTerbaru");

  berita.sort((a, b) =>
    new Date(b.tanggal) - new Date(a.tanggal)
  );

  if (berita.length === 0) {
    tempatBerita.innerHTML =
      '<p class="empty">Belum ada berita yang ditambahkan.</p>';
    return;
  }

  tempatBerita.innerHTML = berita.slice(0, 5).map(item => {
    const article = document.createElement("div");
    article.className = "recent-item";

    const img = document.createElement("img");
    img.src = item.gambar;
    img.alt = "Gambar berita";

    const info = document.createElement("div");

    const title = document.createElement("h4");
    title.textContent = item.judul;

    const date = document.createElement("span");
    date.textContent = item.tanggal;

    info.append(title, date);
    article.append(img, info);

    return article.outerHTML;
  }).join("");

});
