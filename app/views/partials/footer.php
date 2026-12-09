</main>

<script>
  // Menu déroulant sur mobile (petit script maison : bootstrap.bundle.js n'est pas dans le projet)
  (function () {
    var btn = document.getElementById('navToggle');
    var nav = document.getElementById('mainNav');
    if (!btn || !nav) return;
    btn.addEventListener('click', function () {
      var open = nav.classList.toggle('show');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  })();

  // Anti double envoi : un formulaire <form data-once> désactive son bouton dès qu'on l'envoie
  document.querySelectorAll('form[data-once]').forEach(function (f) {
    f.addEventListener('submit', function () {
      var b = f.querySelector('[type=submit]');
      if (b) { b.disabled = true; b.textContent = 'Enregistrement…'; }
    });
  });
</script>
</body>
</html>
