document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('inspectionForm');
  if (!form) return;

  const radios = [...form.querySelectorAll('input[type="radio"]')];
  const total = new Set(radios.map(r => r.name)).size;
  const progress = document.getElementById('progressText');

  const update = () => {
    const done = new Set(radios.filter(r => r.checked).map(r => r.name)).size;
    if (progress) progress.textContent = `${done} dari ${total} indikator dinilai`;
  };

  radios.forEach(r => r.addEventListener('change', update));

  // Preview foto dokumentasi
  form.querySelectorAll('.photo-input').forEach(input => {
    input.addEventListener('change', () => {
      const id = input.id.replace('photo_', '');
      const previewBox = document.getElementById(`preview_${id}`);
      const label = form.querySelector(`label[for="photo_${id}"] .photo-label-text`);
      const file = input.files && input.files[0];

      if (!file) {
        if (previewBox) previewBox.hidden = true;
        if (label) label.textContent = 'Foto Dokumentasi';
        return;
      }

      if (file.size > 5 * 1024 * 1024) {
        alert('Ukuran foto maksimal 5 MB.');
        input.value = '';
        return;
      }

      const reader = new FileReader();
      reader.onload = e => {
        if (previewBox) {
          previewBox.querySelector('img').src = e.target.result;
          previewBox.hidden = false;
        }
        if (label) label.textContent = 'Ganti Foto';
      };
      reader.readAsDataURL(file);
    });
  });

  // Hapus foto yang dipilih
  form.querySelectorAll('.remove-photo-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.target;
      const input = document.getElementById(`photo_${id}`);
      const previewBox = document.getElementById(`preview_${id}`);
      const label = form.querySelector(`label[for="photo_${id}"] .photo-label-text`);

      if (input) input.value = '';
      if (previewBox) {
        previewBox.querySelector('img').src = '';
        previewBox.hidden = true;
      }
      if (label) label.textContent = 'Foto Dokumentasi';
    });
  });

  form.addEventListener('submit', e => {
    const done = new Set(radios.filter(r => r.checked).map(r => r.name)).size;
    if (done !== total) {
      e.preventDefault();
      alert(`Masih ada ${total - done} indikator yang belum diberi skor.`);
      const first = radios.find(r => !form.querySelector(`input[name="${CSS.escape(r.name)}"]:checked`));
      if (first) first.closest('.check-item')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  });

  update();
});