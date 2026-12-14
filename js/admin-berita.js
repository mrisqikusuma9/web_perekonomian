
const form = document.getElementById("formBerita");
const daftar = document.getElementById("daftarBerita");

const inputId = document.getElementById("beritaId");
const inputJudul = document.getElementById("judul");
const inputKategori = document.getElementById("kategori");
const inputTanggal = document.getElementById("tanggal");
const inputGambar = document.getElementById("gambar");
const inputIsi = document.getElementById("isi");

const tombolSimpan = document.getElementById("tombolSimpan");
const tombolBatal = document.getElementById("tombolBatal");
const statusGambar = document.getElementById("statusGambar");

let gambarTerpilih = "";

function tampilkanDaftarBerita() {
  const berita = ambilBerita();

  if (berita.length === 0) {
    daftar.innerHTML = "<p>Belum ada berita.</p>";
    return;
  }

  daftar.innerHTML = berita.map(item => `
    <article class="admin-news-item">
      <img src="${item.gambar}" alt="Gambar berita">

      <div class="admin-news-info">
        <h3>${item.judul}</h3>
        <p>${item.kategori} | ${item.tanggal}</p>
        <button onclick="editBerita('${item.id}')">Edit</button>
        <button onclick="hapusBerita('${item.id}')">Hapus</button>
      </div>
    </article>
  `).join("");
}

inputGambar.addEventListener("change", function () {
  const file = this.files[0];

  if (!file) return;

  if (!file.type.startsWith("image/")) {
    alert("File harus berupa gambar.");
    this.value = "";
    return;
  }

  // Batasi ukuran gambar maksimal 1 MB
  if (file.size > 1024 * 1024) {
    alert("Ukuran gambar maksimal 1 MB.");
    this.value = "";
    return;
  }

  const reader = new FileReader();

  reader.onload = function (e) {
    gambarTerpilih = e.target.result;
    statusGambar.textContent = "Gambar berhasil dipilih.";
  };

  reader.readAsDataURL(file);
});

form.addEventListener("submit", function (e) {
  e.preventDefault();

  const berita = ambilBerita();
  const id = inputId.value || String(Date.now());

  const dataLama = berita.find(item => item.id === id);

  const dataBaru = {
    id,
    judul: inputJudul.value.trim(),
    kategori: inputKategori.value,
    tanggal: inputTanggal.value,
    gambar: gambarTerpilih || dataLama?.gambar || "",
    isi: inputIsi.value.trim()
  };

  if (!dataBaru.gambar) {
    alert("Silakan pilih gambar berita.");
    return;
  }

  const index = berita.findIndex(item => item.id === id);

  if (index >= 0) {
    berita[index] = dataBaru;
  } else {
    berita.push(dataBaru);
  }

  simpanSemuaBerita(berita);

  alert("Berita berhasil disimpan!");

  form.reset();
  resetForm();
  tampilkanDaftarBerita();
});

function editBerita(id) {
  const berita = ambilBerita();
  const item = berita.find(data => data.id === id);

  if (!item) return;

  inputId.value = item.id;
  inputJudul.value = item.judul;
  inputKategori.value = item.kategori;
  inputTanggal.value = item.tanggal;
  inputIsi.value = item.isi;

  gambarTerpilih = item.gambar;
  statusGambar.textContent = "Menggunakan gambar sebelumnya.";

  tombolSimpan.textContent = "Simpan Perubahan";
  tombolBatal.hidden = false;

  window.scrollTo({ top: 0, behavior: "smooth" });
}

function hapusBerita(id) {
  if (!confirm("Apakah kamu yakin ingin menghapus berita ini?")) {
    return;
  }

  const berita = ambilBerita().filter(item => item.id !== id);

  simpanSemuaBerita(berita);
  tampilkanDaftarBerita();
}

function resetForm() {
  inputId.value = "";
  gambarTerpilih = "";
  statusGambar.textContent = "Pilih gambar untuk berita.";
  tombolSimpan.textContent = "Simpan Berita";
  tombolBatal.hidden = true;
  inputGambar.value = "";
}

tombolBatal.addEventListener("click", function () {
  form.reset();
  resetForm();
});

tampilkanDaftarBerita();
