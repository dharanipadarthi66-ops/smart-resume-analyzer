// =============================================
//  SMART RESUME ANALYZER — main.js
// =============================================

document.addEventListener('DOMContentLoaded', () => {

  // --- Upload Zone ---
  const zone      = document.getElementById('uploadZone');
  const fileInput = document.getElementById('resumeFile');
  const fileInfo  = document.getElementById('fileInfo');

  if (zone && fileInput) {
    zone.addEventListener('click', (e) => {
      if (!e.target.classList.contains('upload-btn')) fileInput.click();
    });

    ['dragover','dragenter'].forEach(evt => zone.addEventListener(evt, e => {
      e.preventDefault(); zone.classList.add('drag-over');
    }));
    ['dragleave','drop'].forEach(evt => zone.addEventListener(evt, e => {
      e.preventDefault(); zone.classList.remove('drag-over');
    }));
    zone.addEventListener('drop', e => {
      const file = e.dataTransfer.files[0];
      if (file) setFile(file);
    });
    fileInput.addEventListener('change', () => {
      if (fileInput.files[0]) setFile(fileInput.files[0]);
    });
  }

  function setFile(file) {
    const allowed = ['application/pdf',
      'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    if (!allowed.includes(file.type)) {
      showFileError('Only PDF and DOCX files are accepted.'); return;
    }
    if (file.size > 5 * 1024 * 1024) {
      showFileError('File must be under 5 MB.'); return;
    }
    const dt = new DataTransfer();
    dt.items.add(file);
    fileInput.files = dt.files;

    fileInfo.innerHTML = `✓ &nbsp;<strong>${file.name}</strong> (${(file.size/1024).toFixed(1)} KB)`;
    fileInfo.classList.remove('hidden');
  }

  function showFileError(msg) {
    fileInfo.innerHTML = `⚠ ${msg}`;
    fileInfo.style.background = 'rgba(255,92,92,0.08)';
    fileInfo.style.borderColor = 'rgba(255,92,92,0.25)';
    fileInfo.style.color = '#FF5C5C';
    fileInfo.classList.remove('hidden');
  }

  // --- Character Counter ---
  const jdArea  = document.getElementById('jobDescription');
  const jdCount = document.getElementById('jdCount');
  if (jdArea && jdCount) {
    jdArea.addEventListener('input', () => {
      jdCount.textContent = jdArea.value.length;
    });
  }

  // --- Form Submit Loader ---
  const form = document.getElementById('analyzeForm');
  const btn  = document.getElementById('analyzeBtn');
  if (form && btn) {
    form.addEventListener('submit', () => {
      btn.querySelector('.btn-text').textContent = 'Analyzing…';
      btn.querySelector('.btn-icon').classList.add('hidden');
      btn.querySelector('.btn-loader').classList.remove('hidden');
      btn.disabled = true;
    });
  }

  // --- Results: Animated Ring ---
  const ring = document.querySelector('.score-ring-fill');
  if (ring) {
    const r   = ring.r.baseVal.value;
    const circ = 2 * Math.PI * r;
    const score = parseFloat(ring.dataset.score) || 0;
    ring.style.strokeDasharray  = circ;
    ring.style.strokeDashoffset = circ;
    requestAnimationFrame(() => {
      ring.style.strokeDashoffset = circ - (score / 100) * circ;
    });
  }

  // --- Tabs ---
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.tab;
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
      btn.classList.add('active');
      document.getElementById(target)?.classList.add('active');
    });
  });

});
