const tombolCari = document.querySelector('.tombol-cari');
const keyword    = document.querySelector('.keyword');
const container  = document.querySelector('.container');

if (tombolCari && keyword && container) {
  tombolCari.style.display = 'none';

  keyword.addEventListener('keyup', function () {
    fetch('ajax/ajax_cari.php?keyword=' + encodeURIComponent(keyword.value))
      .then((response) => {
        if (!response.ok) {
          throw new Error('Gagal memuat data pencarian');
        }
        return response.text();
      })
      .then((html) => {
        container.innerHTML = html;
      })
      .catch(() => {
        container.innerHTML = '<p style="color:red;">Terjadi kesalahan saat mencari data.</p>';
      });
  });
}

function previewImage() {
  const gambar     = document.querySelector('.gambar');
  const imgPreview = document.querySelector('.img-preview');
  if (!gambar || !imgPreview || !gambar.files || !gambar.files[0]) {
    return;
  }

  const reader = new FileReader();
  reader.readAsDataURL(gambar.files[0]);
  reader.onload = function (event) {
    imgPreview.src = event.target.result;
  };
}
