<!-- start Simple Custom CSS and JS -->
<script type="text/javascript">
document.addEventListener("DOMContentLoaded", function () {
  const elementos = document.querySelectorAll(".animar-slide-up");

  function mostrarElemento(el) {
    const rect = el.getBoundingClientRect();
    const umbral = window.innerHeight * 0.9;
    if (rect.top < umbral) {
      el.classList.add("visible");
    }
  }

  function revisarScroll() {
    elementos.forEach(el => mostrarElemento(el));
  }

  window.addEventListener("scroll", revisarScroll);
  window.addEventListener("resize", revisarScroll);
  revisarScroll();
});</script>
<!-- end Simple Custom CSS and JS -->
