function filterTable(tableId, query) {
  const table = document.getElementById(tableId);
  if (!table) return;
  const rows = table.querySelectorAll('tbody tr');
  const q = query.toLowerCase();
  rows.forEach(row => {
    row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
  });
}

document.addEventListener('DOMContentLoaded', () => {
  const popovers = document.querySelectorAll('details.popover');
  if (!popovers.length) return;

  let scrollY = 0;

  function lockScroll() {
    scrollY = window.scrollY;
    document.body.style.position = 'fixed';
    document.body.style.top = `-${scrollY}px`;
    document.body.style.left = '0';
    document.body.style.right = '0';
    document.body.style.width = '100%';
  }

  function unlockScroll() {
    if (document.body.style.position === 'fixed') {
      document.body.style.position = '';
      document.body.style.top = '';
      document.body.style.left = '';
      document.body.style.right = '';
      document.body.style.width = '';
      window.scrollTo(0, scrollY);
    }
  }

  function closeAllPopovers(except = null) {
    popovers.forEach(details => {
      if (details !== except && details.hasAttribute('open')) {
        details.removeAttribute('open');
      }
    });
  }

  popovers.forEach(details => {
    details.addEventListener('toggle', () => {
      if (details.open) {
        closeAllPopovers(details);
        lockScroll();

        const summary = details.querySelector('summary');
        const form = details.querySelector('.popover-form');
        
        if (summary && form) {
          const rect = summary.getBoundingClientRect();
          form.style.position = 'fixed';
          form.style.maxHeight = 'calc(100vh - 20px)';
          form.style.overflowY = 'auto';
          
          const formWidth = form.offsetWidth || 260;
          const formHeight = form.offsetHeight;
          
          let left = rect.left;
          if (left + formWidth > window.innerWidth - 10) {
            left = window.innerWidth - formWidth - 10;
          }
          form.style.left = Math.max(10, left) + 'px';
          
          const spaceBelow = window.innerHeight - rect.bottom;
          if (spaceBelow < formHeight + 20) {
            const top = rect.top - formHeight - 6;
            form.style.top = Math.max(10, top) + 'px';
          } else {
            form.style.top = (rect.bottom + 6) + 'px';
          }
        }
      } else {
        const anyOpen = Array.from(popovers).some(d => d.hasAttribute('open'));
        if (!anyOpen) unlockScroll();
      }
    });
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('details.popover')) {
      closeAllPopovers();
      unlockScroll();
    }
  });
});