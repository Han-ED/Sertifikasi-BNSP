document.addEventListener('DOMContentLoaded', () => {
  const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

  navLinks.forEach(link => {
    // Buat elemen underline
    const underline = document.createElement('span');
    underline.classList.add('underline');
    link.appendChild(underline);

    // Hover in
    link.addEventListener('mouseenter', () => {
      underline.style.width = '100%';
    });

    // Hover out
    link.addEventListener('mouseleave', () => {
      underline.style.width = '0';
    });

    // Active click
    link.addEventListener('click', function() {
      navLinks.forEach(l => l.classList.remove('active'));
      this.classList.add('active');
    });
  });
});
