import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
  const rowsContainer = document.getElementById('conv-rows');
  const template = document.getElementById('conv-row-template');
  const addFirstBtn = document.getElementById('add-first');
  if (!rowsContainer || !template) return;

  let nextIndex = (() => {
    const last = rowsContainer.querySelector('.conv-row:last-of-type');
    if (!last) return 0;
    const idx = parseInt(last.getAttribute('data-index') || '0', 10);
    return isNaN(idx) ? 0 : idx + 1;
  })();

  function addRow() {
    const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex));
    const wrapper = document.createElement('div');
    wrapper.innerHTML = html.trim();
    const node = wrapper.firstElementChild;
    rowsContainer.appendChild(node);
    nextIndex += 1;
  }

  function onContainerClick(e) {
    const target = e.target;
    if (!(target instanceof Element)) return;

    if (target.classList.contains('add-row')) {
      e.preventDefault();
      addRow();
    }
    if (target.classList.contains('remove-row')) {
      e.preventDefault();
      const row = target.closest('.conv-row');
      if (!row) return;
      // Keep at least one row
      if (rowsContainer.querySelectorAll('.conv-row').length > 1) {
        row.remove();
      }
    }
  }

  rowsContainer.addEventListener('click', onContainerClick);
  if (addFirstBtn) addFirstBtn.addEventListener('click', (e) => { e.preventDefault(); addRow(); });
});
