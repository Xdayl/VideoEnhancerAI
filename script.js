const input = document.getElementById('video');
const zone = document.getElementById('dropzone');
const info = document.getElementById('fileInfo');
const form = document.getElementById('enhanceForm');
const button = document.getElementById('submitBtn');

function showFile(file) {
  if (!file) return;
  const max = 500 * 1024 * 1024;
  if (file.size > max) {
    alert('O ficheiro ultrapassa o limite de 500 MB.');
    input.value = '';
    return;
  }
  info.textContent = `${file.name} · ${(file.size / (1024*1024)).toFixed(1)} MB`;
}
input.addEventListener('change', () => showFile(input.files[0]));
['dragenter','dragover'].forEach(evt => zone.addEventListener(evt, e => {
  e.preventDefault(); zone.classList.add('drag');
}));
['dragleave','drop'].forEach(evt => zone.addEventListener(evt, e => {
  e.preventDefault(); zone.classList.remove('drag');
}));
zone.addEventListener('drop', e => {
  const file = e.dataTransfer.files[0];
  if (!file) return;
  const dt = new DataTransfer(); dt.items.add(file); input.files = dt.files; showFile(file);
});
form.addEventListener('submit', e => {
  if (!input.files.length) { e.preventDefault(); alert('Escolhe primeiro um vídeo.'); return; }
  button.disabled = true;
  button.innerHTML = 'A preparar o vídeo… <b>⏳</b>';
});
