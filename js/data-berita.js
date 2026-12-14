
const KUNCI_BERITA = "berita_perekonomian";

function ambilBerita() {
  return JSON.parse(localStorage.getItem(KUNCI_BERITA)) || [];
}

function simpanSemuaBerita(data) {
  localStorage.setItem(KUNCI_BERITA, JSON.stringify(data));
}
