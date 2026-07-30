//open custom burger menu
document.getElementById('burgerToggle').addEventListener('click', () => {
  document.getElementById('burgerMenu').classList.toggle('show');
});

//close menu after tab is selected
document.querySelectorAll('#profileTabs .nav-link').forEach(link => {
  link.addEventListener('click', () => {
    document.getElementById('burgerMenu').classList.remove('show');
  });
});