document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('menuToggle');
  const sidebar = document.getElementById('sidebar');
  if (toggle && sidebar) toggle.addEventListener('click', () => sidebar.classList.toggle('show'));

  const service = document.getElementById('serviceSelect');
  const weight = document.getElementById('weightInput');
  const total = document.getElementById('totalPreview');
  const calculate = () => {
    if (!service || !weight || !total) return;
    const option = service.options[service.selectedIndex];
    const price = Number(option?.dataset.price || 0);
    const amount = Number(weight.value || 0) * price;
    total.value = new Intl.NumberFormat('id-ID', {style:'currency',currency:'IDR',maximumFractionDigits:0}).format(amount);
  };
  if (service) service.addEventListener('change', calculate);
  if (weight) weight.addEventListener('input', calculate);
});

function exportTableToCSV(filename) {
  const table = document.getElementById('reportTable');
  if (!table) return;
  const rows = [...table.querySelectorAll('tr')].map(row =>
    [...row.querySelectorAll('th,td')].map(cell => '"' + cell.innerText.replace(/"/g,'""').trim() + '"').join(',')
  );
  const blob = new Blob([rows.join('\n')], {type:'text/csv;charset=utf-8;'});
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.download = filename;
  link.click();
  URL.revokeObjectURL(link.href);
}
