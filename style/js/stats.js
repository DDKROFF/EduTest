document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('table.table').forEach(table => {
    const headers = table.querySelectorAll('th');
    headers.forEach((th, index) => {
      if (th.innerText.trim() === 'Действия') return;
      
      th.style.cursor = 'pointer';
      th.title = 'Нажмите для сортировки';
      th.addEventListener('click', () => {
        const tbody = table.querySelector('tbody');
        if (!tbody) return;
        const rows = Array.from(tbody.querySelectorAll('tr'));
        if (rows.length <= 1) return;
        
        const isAsc = th.dataset.sort === 'asc';
        headers.forEach(h => h.dataset.sort = '');
        th.dataset.sort = isAsc ? 'desc' : 'asc';
        
        rows.sort((a, b) => {
          const aText = a.children[index].innerText.trim();
          const bText = b.children[index].innerText.trim();
          
          const aNum = parseFloat(aText);
          const bNum = parseFloat(bText);
          if (!isNaN(aNum) && !isNaN(bNum)) {
            return isAsc ? bNum - aNum : aNum - bNum;
          }
          
          return isAsc 
            ? bText.localeCompare(aText, 'ru', {numeric: true}) 
            : aText.localeCompare(bText, 'ru', {numeric: true});
        });
        
        rows.forEach(row => tbody.appendChild(row));
      });
    });
  });
});