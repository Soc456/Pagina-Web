document.addEventListener('DOMContentLoaded', function() {
  var tituleTalleres = document.querySelectorAll('.titule-taller');

  tituleTalleres.forEach(function(tituleTaller) {
    tituleTaller.addEventListener('click', function() {
      var lista = this.nextElementSibling;

      // Cerrar todas las listas desplegadas excepto la actual
      document.querySelectorAll('.taller-lista').forEach(function(otherLista) {
        if (otherLista !== lista) {
          otherLista.style.display = "none";
        }
      });

      // Alternar la visibilidad de la lista actual
      if (lista.style.display === "none" || lista.style.display === "") {
        lista.style.display = "block";
      } else {
        lista.style.display = "none";
      }
    });
  });

  var accordions = document.querySelectorAll('.accordion');

  accordions.forEach(function(accordion) {
    accordion.addEventListener('click', function() {
      accordions.forEach(function(item) {
        if (item !== accordion) {
          item.classList.remove('active');
          item.nextElementSibling.style.display = 'none';
        }
      });

      accordion.classList.toggle('active');
      var panel = accordion.nextElementSibling;
      panel.style.display = panel.style.display === 'block' ? 'none' : 'block';
    });
  });

  // Detectar cuando el footer es visible y cuando el WhatsApp flotante lo toque
  window.addEventListener('scroll', function() {
    var footer = document.querySelector('footer');
    var whatsappIcon = document.querySelector('.icono-whatsapp');
    var rectFooter = footer.getBoundingClientRect();
    var rectWhatsapp = whatsappIcon.getBoundingClientRect();

    // Verifica si el footer está en la vista
    if (rectFooter.top <= window.innerHeight && rectFooter.bottom >= 0) {
      footer.classList.add('visible');
    } else {
      footer.classList.add('visible');
    }

    // Si el footer es visible y el WhatsApp está tocando el footer, aplicamos el desvanecimiento
    if (rectFooter.top <= window.innerHeight && rectWhatsapp.bottom > rectFooter.top) {
      whatsappIcon.classList.add('fadeOut'); // Aplica la animación de desvanecimiento
    } else {
      whatsappIcon.classList.remove('fadeOut'); // Restablece el ícono si no está tocando el footer
    }
  });
});