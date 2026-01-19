document.addEventListener('DOMContentLoaded', () => {

  const searchInput = document.querySelector('#search');
  const searchBtn = document.querySelector('#searchBtn');
  const rows = document.querySelectorAll('.task-table tr');

  searchBtn.addEventListener('click', () => {
    const keyword = searchInput.value.toLowerCase();

    rows.forEach((row, index) => {
      if (index === 0) return;

      const taskTitle = row.cells[0].innerText.toLowerCase();

      row.style.display = taskTitle.includes(keyword) ? '' : 'none';
    });
  });

});

