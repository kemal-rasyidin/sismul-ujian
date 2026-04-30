<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
</main>

<footer class="border-t border-white/8 mt-8">
  <div class="max-w-6xl mx-auto px-6 py-12">
    <div class="flex flex-col sm:flex-row gap-2 justify-between items-center text-white/25 text-xs">
      <p>Copyright &copy; <span id="year"></span> Kelompok 9</p>
    </div>
  </div>
</footer>

<script>
  document.getElementById('year').textContent = new Date().getFullYear();

  const toggle = document.getElementById('menu-toggle');
  const menu = document.getElementById('mobile-menu');
  toggle.addEventListener('click', () => {
    menu.classList.toggle('open');
  });

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.style.animationName = 'slideUp';
        e.target.style.animationFillMode = 'forwards';
        observer.unobserve(e.target);
      }
    });
  }, {
    threshold: 0.1
  });

  document.querySelectorAll('[data-delay]').forEach(el => observer.observe(el));
</script>
</body>

</html>