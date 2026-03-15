<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Empoderate</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

  <!-- bootstrap links -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <!-- bootstrap links -->

  <!--Se llama los archivos css-->
  <link rel="stylesheet" href="principal.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="about.css">
  <link rel="stylesheet" href="talleres.css">
  <link rel="stylesheet" href="modal.css">
  <link rel="stylesheet" href="formaciones.css">
  <link rel="stylesheet" href="popupStyles.css">
  <link rel="stylesheet" href="contacto.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="whatsappFlotante.css">
  <link rel="stylesheet" href="normalize.css">

  <!-- fonts links -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500&display=swap" rel="stylesheet">
  <!-- fonts links -->
</head>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener("click", function(e) {
        let targetId = this.getAttribute("href");

        // Verifica si el enlace está dentro de un modal
        if (this.closest(".modal")) {
          e.preventDefault(); // Evita la navegación inmediata dentro del modal

          let modal = document.querySelector(".modal.show"); // Encuentra el modal abierto

          if (modal) {
            let modalInstance = bootstrap.Modal.getInstance(modal);
            modalInstance.hide(); // Cierra el modal

            // Espera a que el modal se cierre antes de hacer scroll
            setTimeout(() => {
              document.querySelector(targetId).scrollIntoView({
                behavior: "smooth"
              });
            }, 500);
          }
        }
      });
    });
  });
</script>



<body>

  <!--Barra de navegación-->
  <div class="all-content">

    <nav class="navbar navbar-expand-lg" id="navbar">
      <div class="container-fluid custom-container">
        <div class="log">
          <!--Quite el id que estaba en class y lo coloque en img, además puse el tamaño del logo
          para que se vea más visible puede ser modificable-->
          <a class="navbar-brand" href="#"><img src="images/Logo.png" id="logo" alt="" style="max-width: 165px; height: auto;"></a>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span><i class="fa-solid fa-bars" style="color: red; font-size: 23px;"></i></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" href="#"><i class="fas fa-home"></i> Principal</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about"><i class="fas fa-info-circle"></i> Nosotros</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#talleres"><i class="fas fa-cogs"></i> Talleres</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#formacion"><i class="fas fa-graduation-cap"></i> Formaciones</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#contact"><i class="fas fa-envelope"></i> Contacto</a>
            </li>
          </ul>
        </div>

      </div>
    </nav>
  </div>

  <script>
    window.onscroll = function() {
      let scrollTotal = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      let scrollActual = document.documentElement.scrollTop;
      let ancho = (scrollActual / scrollTotal) * 100;
      document.getElementById("barra-progreso").style.width = ancho + "%";
    };
  </script>


  <!-- home section -->
  <section id="home">
    <div class="content">
      <h3>DESCUBRE LA MEJOR VERSIÓN DE TI Y EMPODERA TU VIDA</h3>
    </div>
  </section>
  <!-- home section -->

  <!-- About Section -->
  <div class="about" id="about">
    <div class="container">
      <!-- quite el h2 y la linea roja que pusieron acá -->
      <div class="heading3">Sobre Nosotros</div>

      <div class="row">
        <!-- Imagen -->
        <!-- Agregue este y lo cambie para que esté alineado con el texto -->
        <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
          <div class="about-image">
            <img src="https://www.marketingdirecto.com/wp-content/uploads/2021/09/cinco-tipos-liderazgo.png">
          </div>
        </div>

        <!-- Contenido -->
        <div class="col-md-6 about-content">
          <h3><b>Nosotros somos expertos en transformar líderes, preparando a equipos para enfrentar desafíos.</b></h3>
          <p>
            Combinamos múltiples facetas para ofrecerle un servicio altamente personalizado, lo que significa que podemos ser tan adaptables y receptivos como sea necesario para hacer realidad su visión. Creemos en mantener una mente abierta a nuevas soluciones, posibilidades y desafíos. Es lo que nos ha permitido innovar de maneras que continúan cautivando a nuestros valiosos clientes.
          </p>
        </div>
      </div>
    </div>
  </div>
  <!-- About Section -->


  <!-- TALLERES -->
  <section id="talleres" class="talleres">
    <div class="container">
      <div class="heading3">Talleres</div>
      <p class="descripcion">Explora nuestros talleres diseñados para potenciar tu crecimiento personal y profesional.</p>
      <style>
        .descripcion {
          font-size: 1.4rem;
          color: #555;
          margin-bottom: 30px;
          /* Aumenta el espacio debajo */
          text-align: center;
          /* Centra el texto */
          max-width: 80%;
          /* Limita el ancho para que no sea muy extenso */
          margin-left: auto;
          margin-right: auto;
        }
      </style>
    </div>
    <div class="container" id="container2">
      <div class="row">
        <!-- Taller 1: Para ti mujer -->
        <div class="col-12 py-3 py-md-0">
          <div class="card cartaller">
            <a class="titule-taller" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalParaTiMujer">PARA TI MUJER</a>
          </div>
        </div>

        <!-- Modal para el taller "Para ti mujer" -->
        <div class="modal fade" id="modalParaTiMujer" tabindex="-1" aria-labelledby="modalParaTiMujerLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalParaTiMujerLabel">Taller "Para ti mujer"</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <!-- Imagen -->
                <img src="https://dobetter.esade.edu/sites/default/files/post/2022-04/mujeres-liderazgo-mobi.jpg" alt="Imagen del taller" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">

                <p>Este taller está diseñado para ayudar a las mujeres a descubrir su poder interior, promover su bienestar físico y mental, y fomentar la autonomía en todos los aspectos de su vida.</p>
                <h4>Agenda:</h4>
                <ul>
                  <li><strong>Fecha:</strong> 10 de Febrero de 2025</li>
                  <li><strong>Hora:</strong> 10:00 AM - 12:00 PM</li>
                  <li><strong>Plataforma:</strong> Zoom</li>
                </ul>
                <h4>Registro:</h4>
                <ul>
                  <li style="margin-bottom: 10px;">
                    <strong>Formulario de contacto:</strong>
                    Regístrate enviando tus datos a través del formulario en la sección de
                    <a href="#contact">
                      <i class="fa-solid fa-file-lines" style="color: #ffc107;"></i> Contacto
                    </a>.
                  </li>
                  <li>
                    <strong>WhatsApp:</strong>
                    Envía un mensaje con tu nombre y taller de interés al
                    <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20el%20taller%20Para%20ti%20Mujer,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank">
                      <i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> +51 993 207 538
                    </a>.
                  </li>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Taller 2: Adolescente -->
        <div class="col-12 py-3 py-md-0">
          <div class="card cartaller">
            <a class="titule-taller" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalAdolescente">ADOLESCENTE</a>
          </div>
        </div>

        <!-- Modal para el taller "Adolescente" -->
        <div class="modal fade" id="modalAdolescente" tabindex="-1" aria-labelledby="modalAdolescenteLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalAdolescenteLabel">Taller "Adolescente"</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <!-- Imagen -->
                <img src="https://scholasticaprep.com/cdn/shop/articles/9-consejos-para-impulsar-el-liderazgo-en-adolescentes_c972126e-83a5-4f8e-9afb-2f386b3b2132_960x540_crop_center.jpg?v=1642704036" alt="Imagen del taller" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p>Este taller está orientado a los adolescentes, ayudándoles a gestionar sus emociones y prepararse para afrontar retos tanto en su vida personal como profesional.</p>
                <h4>Agenda:</h4>
                <ul>
                  <li><strong>Fecha:</strong> 11 de Febrero de 2025</li>
                  <li><strong>Hora:</strong> 11:00 AM - 1:00 PM</li>
                  <li><strong>Plataforma:</strong> Zoom</li>
                </ul>
                <h4>Registro:</h4>
                <ul>
                  <li style="margin-bottom: 10px;">
                    <strong>Formulario de contacto:</strong>
                    Regístrate enviando tus datos a través del formulario en la sección de
                    <a href="#contact">
                      <i class="fa-solid fa-file-lines" style="color: #ffc107;"></i> Contacto
                    </a>.
                  </li>
                  <li>
                    <strong>WhatsApp:</strong>
                    Envía un mensaje con tu nombre y taller de interés al
                    <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20el%20taller%20Adolescente,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank">
                      <i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> +51 993 207 538
                    </a>.
                  </li>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Taller 3: Empoderamiento -->
        <div class="col-12 py-3 py-md-0">
          <div class="card cartaller">
            <a class="titule-taller" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalEmpoderamiento">EMPODERAMIENTO</a>
          </div>
        </div>

        <!-- Modal para el taller "Empoderamiento" -->
        <div class="modal fade" id="modalEmpoderamiento" tabindex="-1" aria-labelledby="modalEmpoderamientoLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalEmpoderamientoLabel">Taller "Empoderamiento"</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <!-- Imagen -->
                <img src="https://www.aktua3.es/wp-content/uploads/2017/11/empoderamiento-para-todos.jpg" alt="Imagen del taller" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p>En este taller, nos enfocamos en brindar herramientas para el empoderamiento personal, desde el autoconocimiento hasta el desarrollo de habilidades prácticas para alcanzar el éxito.</p>
                <h4>Agenda:</h4>
                <ul>
                  <li><strong>Fecha:</strong> 12 de Febrero de 2025</li>
                  <li><strong>Hora:</strong> 10:00 AM - 12:00 PM</li>
                  <li><strong>Plataforma:</strong> Zoom</li>
                </ul>
                <h4>Registro:</h4>
                <ul>
                  <li style="margin-bottom: 10px;">
                    <strong>Formulario de contacto:</strong>
                    Regístrate enviando tus datos a través del formulario en la sección de
                    <a href="#contact">
                      <i class="fa-solid fa-file-lines" style="color: #ffc107;"></i> Contacto
                    </a>.
                  </li>
                  <li>
                    <strong>WhatsApp:</strong>
                    Envía un mensaje con tu nombre y taller de interés al
                    <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20el%20taller%20Empoderamiento,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank">
                      <i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> +51 993 207 538
                    </a>.
                  </li>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Taller 4: Crecimiento Personal -->
        <div class="col-12 py-3 py-md-0">
          <div class="card cartaller">
            <a class="titule-taller" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalCrecimientoPersonal">CRECIMIENTO PERSONAL</a>
          </div>
        </div>

        <!-- Modal para el taller "Crecimiento Personal" -->
        <div class="modal fade" id="modalCrecimientoPersonal" tabindex="-1" aria-labelledby="modalCrecimientoPersonalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalCrecimientoPersonalLabel">Taller "Crecimiento Personal"</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <!-- Imagen -->
                <img src="https://alentaequipo.es/wp-content/uploads/2021/03/CoachingLiderazgoPersonal-thegem-blog-default.jpg" alt="Imagen del taller" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p>Este taller tiene como objetivo brindar las herramientas necesarias para que las personas logren un crecimiento integral en todos los aspectos de su vida, tanto personal como profesional.</p>
                <h4>Agenda:</h4>
                <ul>
                  <li><strong>Fecha:</strong> 10 de Febrero de 2025</li>
                  <li><strong>Hora:</strong> 3:00 PM - 5:00 PM</li>
                  <li><strong>Plataforma:</strong> Zoom</li>
                </ul>
                <h4>Registro:</h4>
                <ul>
                  <li style="margin-bottom: 10px;">
                    <strong>Formulario de contacto:</strong>
                    Regístrate enviando tus datos a través del formulario en la sección de
                    <a href="#contact">
                      <i class="fa-solid fa-file-lines" style="color: #ffc107;"></i> Contacto
                    </a>.
                  </li>
                  <li>
                    <strong>WhatsApp:</strong>
                    Envía un mensaje con tu nombre y taller de interés al
                    <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20el%20taller%20Crecimiento%20Personal,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank">
                      <i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> +51 993 207 538
                    </a>.
                  </li>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Taller 5: Espiritualidad -->
        <div class="col-12 py-3 py-md-0">
          <div class="card cartaller">
            <a class="titule-taller" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalEspiritualidad">ESPIRITUALIDAD</a>
          </div>
        </div>

        <!-- Modal para el taller "Espiritualidad" -->
        <div class="modal fade" id="modalEspiritualidad" tabindex="-1" aria-labelledby="modalEspiritualidadLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalEspiritualidadLabel">Taller "Espiritualidad"</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <!-- Imagen -->
                <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEj5tVANKXeqINPkKysYSBeJbvWCf0wF-Y1IQW_005-oAnZgpt7ttUczPxo6h0dcPObYwnUyufLBw79hWXtPhhBDFUciOZheQV2OkrOSHou9tc_mbJ6vNO4sA_T-AivDPvt9NqmUUDDCdD-l/s1600/liderazgo-revista+la+fuente.jpg" alt="Imagen del taller" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p>Este taller tiene como objetivo guiar a los participantes en el camino hacia el autoconocimiento y el desarrollo de una conexión más profunda con su ser interior.</p>
                <h4>Agenda:</h4>
                <ul>
                  <li><strong>Fecha:</strong> 12 de Marzo de 2025</li>
                  <li><strong>Hora:</strong> 6:00 PM - 8:00 PM</li>
                  <li><strong>Plataforma:</strong> Zoom</li>
                </ul>
                <h4>Registro:</h4>
                <ul>
                  <li style="margin-bottom: 10px;">
                    <strong>Formulario de contacto:</strong>
                    Regístrate enviando tus datos a través del formulario en la sección de
                    <a href="#contact">
                      <i class="fa-solid fa-file-lines" style="color: #ffc107;"></i> Contacto
                    </a>.
                  </li>
                  <li>
                    <strong>WhatsApp:</strong>
                    Envía un mensaje con tu nombre y taller de interés al
                    <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20el%20taller%20Espiritualidad,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank">
                      <i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> +51 993 207 538
                    </a>.
                  </li>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>
  </section>
  <!-- FIN DE TALLERES -->



  <!-- Formaciones -->
  <section id="formacion" class="formacion">
    <div class="container text-center">
      <div class="heading3 mb-4">Formaciones</div>
      <p class="descripcion-formaciones">
        Descubre nuestras formaciones especializadas para desarrollar habilidades clave en tu camino profesional.
      </p>
      <style>
        .descripcion-formaciones {
          font-size: 1.4rem;
          color: #444;
          margin-bottom: 30px;
          /* Aumenta el espacio debajo */
          text-align: center;
          /* Centra el texto */
          max-width: 80%;
          /* Limita el ancho para que no sea muy extenso */
          margin-left: auto;
          margin-right: auto;
        }
      </style>
    </div>
    <div class="container">
      <div class="row justify-content-center">
        <!-- Cada tarjeta ocupa 1/3 del ancho en pantallas medianas y más grandes -->
        <div class="col-12 col-md-4 py-3 d-flex justify-content-center">
          <div class="card formacion-card">
            <div class="formacion-titulo">PARA TI MUJER</div>
            <ul class="formacion-lista">
              <!-- Enlace que abre el popup -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller1">Liderazgo Personal para Mujeres</a></li>
              <!-- Enlace que abre el popup con el nombre del segundo subtaller -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller2">Empoderamiento Profesional Femenino</a></li>
            </ul>
          </div>
        </div>

        <!-- Popup SUBTALLER 1 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller1" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Liderazgo Personal para Mujeres</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://www.nosotras.com.mx/wp-content/uploads/2024/02/cualidades-basicas-de-una-mujer-lider-1.jpg" alt="Imagen del taller" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 15 de febrero de 2025</p>
                <p><strong>Fecha de finalización:</strong> 15 de marzo de 2025</p>
                <p><strong>Plataforma:</strong> Zoom</p>
                <p><strong>Descripción:</strong> Desarrolla tu autoconfianza y habilidades de liderazgo personal para sobresalir en diversos contextos. Aprenderás a tomar decisiones efectivas, gestionar tu tiempo y mejorar tu comunicación interpersonal para liderar con éxito.</p>
                <p><strong>Objetivos:</strong> Mejorar la autoestima, tomar decisiones asertivas y potenciar habilidades de comunicación.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Liderazgo%20Personal%20para%20Mujeres,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Popup SUBTALLER 2 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller2" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Empoderamiento Profesional Femenino</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://miguelcarbonell.me/wp-content/uploads/2021/09/mujeres-y-empresas-carbonell-.jpg" alt="Imagen del taller" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 22 de febrero de 2025</p>
                <p><strong>Fecha de finalización:</strong> 22 de marzo de 2025</p>
                <p><strong>Plataforma:</strong> Zoom</p>
                <p><strong>Descripción:</strong> Aprende a mejorar tu visibilidad en el trabajo, negociar efectivamente y aprovechar tus fortalezas para avanzar en tu carrera profesional. Este subtaller también incluye herramientas para superar obstáculos laborales comunes y fomentar un entorno inclusivo.</p>
                <p><strong>Objetivos:</strong> Aumentar la presencia profesional, habilidades de negociación y crear ambientes laborales más equitativos.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Empoderamiento%20Profesional%20Femenino,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>



        <div class="col-12 col-md-4 py-3 d-flex justify-content-center">
          <div class="card formacion-card">
            <div class="formacion-titulo">PARA ADOLESCENTES</div>
            <ul class="formacion-lista">
              <!-- Enlace que abre el popup -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller3">Liderazgo Juvenil</a></li>
              <!-- Enlace que abre el popup con el nombre del segundo subtaller -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller4">Gestión Emocional para Adolescentes</a></li>
            </ul>
          </div>
        </div>

        <!-- Popup SUBTALLER 3 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller3" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Liderazgo Juvenil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://i.ibb.co/t8GhhTw/Liderazgo-imagen-1.jpg" alt="Imagen del taller" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 3 de marzo de 2025</p>
                <p><strong>Fecha de finalización:</strong> 3 de abril de 2025</p>
                <p><strong>Plataforma:</strong> Zoom</p>
                <p><strong>Descripción:</strong> Aprende a liderar en tu entorno, fortalecer tu confianza personal y trabajar en equipo para alcanzar metas comunes.</p>
                <p><strong>Objetivos:</strong> Mejorar habilidades de liderazgo y trabajo en equipo, desarrollar confianza personal.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Liderazgo%20Juvenil,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Popup SUBTALLER 4 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller4" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Gestión Emocional para Adolescentes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://institutolastorressigloxxi.edu.mx/wp-content/uploads/2021/04/cute-portrayal-of-range-of-different-emotions-scaled.jpg" alt="Imagen del taller" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 7 de febrero de 2025</p>
                <p><strong>Fecha de finalización:</strong> 7 de marzo de 2025</p>
                <p><strong>Plataforma:</strong> Zoom</p>
                <p><strong>Descripción:</strong> Este curso está diseñado para ayudar a los adolescentes a identificar y gestionar sus emociones de manera efectiva. A través de técnicas y herramientas, aprenderán a manejar el estrés, la ansiedad y otros desafíos emocionales comunes, desarrollando habilidades para tomar decisiones más equilibradas y mejorar sus relaciones interpersonales.</p>
                <p><strong>Objetivos:</strong> Mejorar la inteligencia emocional, la toma de decisiones y las habilidades interpersonales.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Gestión%20Emocional%20para%20Adolescentes,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>


        <div class="col-12 col-md-4 py-3 d-flex justify-content-center">
          <div class="card formacion-card">
            <div class="formacion-titulo">EMPODERAMIENTO</div>
            <ul class="formacion-lista">
              <!-- Enlace que abre el popup del primer subtaller -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller5">Empoderamiento Personal</a></li>
              <!-- Enlace que abre el popup del segundo subtaller -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller6">Empoderamiento Profesional</a></li>
            </ul>
          </div>
        </div>

        <!-- Popup SUBTALLER 5 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller5" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Empoderamiento Personal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://www.recursosdeautoayuda.com/wp-content/uploads/2019/06/empoderamiento.jpg" alt="Empoderamiento Personal" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 3 de febrero de 2025</p>
                <p><strong>Fecha de finalización:</strong> 3 de marzo de 2025</p>
                <p><strong>Plataforma:</strong> Microsoft Teams</p>
                <p><strong>Descripción:</strong> Un curso diseñado para fortalecer la autoestima, la autoconfianza y el sentido de propósito. A través de actividades interactivas, los participantes aprenderán a superar barreras internas y externas para alcanzar su máximo potencial y tomar control de sus decisiones personales.</p>
                <p><strong>Objetivos:</strong> Potenciar la autoconfianza, mejorar la toma de decisiones y aprender a establecer metas realistas para el crecimiento personal.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Empoderamiento%20Personal,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>


        <!-- Popup SUBTALLER 6 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller6" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Empoderamiento Profesional</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://www.bizneo.com/blog/wp-content/uploads/2020/02/empoderamiento-empresarial.jpg" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 10 de marzo de 2025</p>
                <p><strong>Fecha de finalización:</strong> 10 de abril de 2025</p>
                <p><strong>Plataforma:</strong> Microsoft Teams</p>
                <p><strong>Descripción:</strong> Este curso se centra en cómo mejorar la visibilidad y las oportunidades profesionales. Los participantes aprenderán a negociar de manera efectiva, desarrollar sus habilidades de liderazgo y superar los desafíos de un entorno laboral competitivo. Además, se brindarán herramientas para crear una red profesional sólida y una carrera exitosa.</p>
                <p><strong>Objetivos:</strong> Incrementar la visibilidad profesional, habilidades de negociación y liderazgo en el entorno laboral.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Empoderamiento%20Profesional,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>



        <div class="col-12 col-md-4 py-3 d-flex justify-content-center">
          <div class="card formacion-card">
            <div class="formacion-titulo">CRECIMIENTO PERSONAL</div>
            <ul class="formacion-lista">
              <!-- Enlace que abre el popup -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller7">Gestión del Estrés y la Ansiedad</a></li>
              <!-- Enlace que abre el popup con el nombre del segundo subtaller -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller8">Inteligencia Emocional para el Éxito</a></li>
            </ul>
          </div>
        </div>

        <!-- Popup SUBTALLER 7 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller7" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Gestión del Estrés y la Ansiedad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://umanizales.edu.co/sites/default/files/uploads/2016/09/Diapositiva7.jpg" alt="Imagen del taller" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 1 de marzo de 2025</p>
                <p><strong>Fecha de finalización:</strong> 1 de abril de 2025</p>
                <p><strong>Plataforma:</strong> Microsoft Teams</p>
                <p><strong>Descripción:</strong> Aprende a identificar los factores que generan estrés y ansiedad en tu vida y cómo gestionarlos de manera efectiva. Este curso te brindará herramientas prácticas para mantener un equilibrio emocional y una mejor calidad de vida.</p>
                <p><strong>Objetivos:</strong> Reducir los niveles de estrés, mejorar la gestión emocional y aumentar la resiliencia.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Gestión%20del%20Estrés%20y%20la%20Ansiedad,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Popup SUBTALLER 8 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller8" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Inteligencia Emocional para el Éxito</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://mentevita.com/wp-content/uploads/2022/08/successful-company-with-happy-workers-2021-08-26-17-31-04-utc.jpg" alt="Imagen del taller" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 5 de marzo de 2025</p>
                <p><strong>Fecha de finalización:</strong> 5 de abril de 2025</p>
                <p><strong>Plataforma:</strong> Microsoft Teams</p>
                <p><strong>Descripción:</strong> Desarrolla tu inteligencia emocional para mejorar la toma de decisiones, manejar tus emociones en situaciones difíciles y alcanzar el éxito personal y profesional. Aprenderás técnicas para aumentar tu autoconocimiento y empatía.</p>
                <p><strong>Objetivos:</strong> Mejorar la autorregulación emocional, aumentar la empatía y la toma de decisiones acertadas.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Inteligencia%20Emocional%20para20%el%20Éxito,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>



        <div class="col-12 col-md-4 py-3 d-flex justify-content-center">
          <div class="card formacion-card">
            <div class="formacion-titulo">ESPIRITUALIDAD</div>
            <ul class="formacion-lista">
              <!-- Enlace que abre el popup del primer subtaller -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller9">Bienestar Espiritual</a></li>
              <!-- Enlace que abre el popup del segundo subtaller -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller10">Conexión Espiritual Profunda</a></li>
            </ul>
          </div>
        </div>

        <!-- Popup SUBTALLER 9 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller9" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Bienestar Espiritual</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://proleon.com.mx/wp-content/uploads/2023/09/pexels-prasanth-inturi-1051838-1080x675.jpg" alt="Bienestar Espiritual" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 12 de marzo de 2025</p>
                <p><strong>Fecha de finalización:</strong> 12 de abril de 2025</p>
                <p><strong>Plataforma:</strong> Zoom</p>
                <p><strong>Descripción:</strong> Un curso que te guiará a través de prácticas espirituales para alcanzar un estado de paz interior, balance emocional y conexión con tu ser superior. A través de la meditación, la reflexión y la conexión con la naturaleza, aprenderás herramientas para fomentar tu bienestar espiritual y mental.</p>
                <p><strong>Objetivos:</strong> Desarrollar la paz interior, reducir el estrés y promover una vida plena y equilibrada.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Bienestar%20Espiritual,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>


        <!-- Popup SUBTALLER 10 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller10" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Conexión Espiritual Profunda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://img.freepik.com/fotos-premium/establecer-profunda-conexion-espiritual-traves-meditacion-comunicacion-astral-telepatia-concepto-conexion-espiritual-meditacion-comunicacion-astral-telepatia-experiencias-profundas_864588-109072.jpg" alt="Conexión Espiritual Profunda" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 15 de marzo de 2025</p>
                <p><strong>Fecha de finalización:</strong> 15 de abril de 2025</p>
                <p><strong>Plataforma:</strong> Zoom</p>
                <p><strong>Descripción:</strong> Explora prácticas avanzadas para profundizar tu conexión espiritual. Este curso incluye técnicas como la meditación guiada, el yoga espiritual y la práctica de gratitud, todo orientado a alcanzar un estado de claridad mental y conexión profunda con tu ser interior.</p>
                <p><strong>Objetivos:</strong> Fomentar una conexión profunda con el ser interior, mejorar la conciencia espiritual y desarrollar prácticas de mindfulness.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Conexión%20Espiritual%20Profunda,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>


        <div class="col-12 col-md-4 py-3 d-flex justify-content-center">
          <div class="card formacion-card">
            <div class="formacion-titulo">MICELANEAS</div>
            <ul class="formacion-lista">
              <!-- Enlace que abre el popup del primer subtaller -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller11">Gestión del Estrés</a></li>
              <!-- Enlace que abre el popup del segundo subtaller -->
              <li><a href="#" data-bs-toggle="modal" data-bs-target="#popupSubtaller12">Desarrollo de la Inteligencia Emocional</a></li>
            </ul>
          </div>
        </div>

        <!-- Popup SUBTALLER 11 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller11" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Gestión del Estrés</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://asispa.org/wp-content/uploads/2023/08/Estres-en-el-trabajo-ASISPA.jpg" alt="Gestión del Estrés" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 10 de abril de 2025</p>
                <p><strong>Fecha de finalización:</strong> 10 de mayo de 2025</p>
                <p><strong>Plataforma:</strong> Microsoft Teams</p>
                <p><strong>Descripción:</strong> Aprende a manejar el estrés de manera efectiva mediante técnicas de relajación, mindfulness y gestión emocional. Este curso te enseñará cómo reducir la ansiedad, aumentar tu resiliencia y encontrar un equilibrio entre las demandas de la vida diaria.</p>
                <p><strong>Objetivos:</strong> Reducir el estrés, mejorar la concentración y fomentar la calma en momentos de alta presión.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Gestión%20del%20Estrés,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Popup SUBTALLER 12 -->
        <div class="modal fade popup-subtaller popup-formacion" id="popupSubtaller12" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Desarrollo de la Inteligencia Emocional</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <img src="https://www.terapify.com/blog/wp-content/uploads/2020/09/Consejos-para-desarrollar-tu-inteligencia-emocional.png" alt="Desarrollo de la Inteligencia Emocional" class="img-fluid" style="max-width: 100%; height: auto; margin-bottom: 20px;">
                <p><strong>Fecha de inicio:</strong> 20 de abril de 2025</p>
                <p><strong>Fecha de finalización:</strong> 20 de mayo de 2025</p>
                <p><strong>Plataforma:</strong> Microsoft Teams</p>
                <p><strong>Descripción:</strong> En este curso aprenderás a identificar, comprender y gestionar tus emociones para mejorar tus relaciones interpersonales, la toma de decisiones y tu bienestar general. A través de ejercicios prácticos y ejemplos reales, podrás desarrollar una mayor conciencia emocional.</p>
                <p><strong>Objetivos:</strong> Desarrollar habilidades de autocontrol emocional, mejorar las relaciones y gestionar las emociones de manera efectiva.</p>
                <h4 style="font-weight: bold; text-align: center;">Medios de Contacto:</h4>
                <ul style="list-style-type: none; padding: 0; text-align: center; margin-bottom: 10px;">
                  <a href="#contact"><span class="icon"><i class="fas fa-envelope" style="color: #ffc107;"></i></span> <span class="text">Formulario de Contacto</span></a>

                </ul>
                <ul style="list-style-type: none; padding: 0; text-align: center;">
                  <a href="https://wa.me/993207538?text=¡Hola!%20Quisiera%20saber%20más%20detalles%20sobre%20la%20formación%20Desarrollo%20de%20la%20Inteligencia%20Emocional,%20¿me%20podrías%20ayudar?%20Gracias." target="_blank"><span class="icon"><i class="fab fa-whatsapp" style="color: #25D366;"></i></span> <span class="text">+51 993 207 538</span></a>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Formaciones -->

  <!-- Contact -->
  <section class="contact" id="contact">
    <div class="container">
      <div class="heading3"> CONTACTANOS </div>
      <div class="row justify-content-center">
        <div class="col-md-6 mb-4">
          <div class="card shadow-sm">
            <div class="card-body">
              <form action="formulario.php" method="POST" id="contactForm" class="contact-form" onsubmit="return validarFormulario();">
                <!-- Campo Nombre (sin números, mínimo 2 caracteres y máximo 10) -->
                <div class="input-block col-12">
                  <input type="text" id="nombre" name="nombre" class="form-control" placeholder=" " />
                  <label for="nombre">Nombre</label>
                  <small id="nombreWarning" class="text-danger" style="display: none;">El nombre debe tener entre 2 y 10 caracteres, sin números ni espacios y debe contener al menos una vocal.</small>
                </div>

                <!-- Campo Apellido (sin números, mínimo 2 caracteres y máximo 10) -->
                <div class="input-block col-12">
                  <input type="text" id="apellido" name="apellido" class="form-control" placeholder=" " />
                  <label for="apellido">Apellido</label>
                  <small id="apellidoWarning" class="text-danger" style="display: none;">El apellido debe tener entre 2 y 10 caracteres, sin números ni espacios y debe contener al menos una vocal.</small>
                </div>

                <!-- Campo Correo Electrónico (debe tener formato @gmail.com) -->
                <div class="input-block">
                  <input type="email" id="email" name="email" class="form-control" placeholder=" " />
                  <label for="email">Correo Electrónico</label>
                  <small id="emailWarning" class="text-danger" style="display: none;">El correo debe tener al menos 2 letras antes de @gmail.com.</small>
                </div>

                <!-- Campo Teléfono (solo números, debe comenzar con 9 y ser 9 dígitos) -->
                <div class="input-block">
                  <input type="text" id="telefono" name="telefono" class="form-control" placeholder=" " />
                  <label for="telefono">Teléfono</label>
                  <small id="telefonoWarning" class="text-danger" style="display: none;">El teléfono debe comenzar con 9 y tener 9 dígitos.</small>
                </div>

                <!-- Campo Mensaje -->
                <div class="input-block textarea">
                  <textarea id="mensaje" name="mensaje" class="form-control" placeholder=" "></textarea>
                  <label for="mensaje">Mensaje</label>
                  <small id="mensajeWarning" class="text-danger" style="display: none;">El mensaje no puede estar vacío.</small>
                </div>

                <input type="submit" value="ENVIAR MENSAJE" name="enviar" class="btn"></input>

              </form>
            </div>
          </div>
        </div>

        <div class="col-md-5">
          <div class="card shadow-sm bg-secondarys text-white p-4 rounded">
            <div class="card-body">
              <h1 class="mb-4">Información</h1>
              <p>
                <a href="mailto:coach@lilyramos.com.pe" style="text-decoration: none;" target="_blank">
                  <i class="fa-regular fa-envelope"></i>
                </a>
                coach@lilyramos.com.pe
              </p>
              <p><i class="fa-solid fa-phone"></i> +51 993 207 538</p>
              <p><i class="fa-solid fa-laptop"></i> Cursos 100% virtuales, accede desde cualquier lugar</p>
              <p>Aprende a tu ritmo con nuestros cursos en línea y mejora tus habilidades desde casa.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div id="barra-progreso"></div>

  <style>
    #barra-progreso {
      position: fixed;
      top: 0;
      left: 0;
      width: 0;
      height: 5px;
      background: skyblue;
    }
  </style>


  <!-- Flecha de regreso al index -->
  <a id="btnSubir" href="index.php">
    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="12" cy="12" r="10" stroke-opacity="0.5"></circle>
      <path d="M16 12l-4-4-4 4" stroke-opacity="0.9"></path>
    </svg>
  </a>

  <style>
    #btnSubir {
      position: fixed;
      bottom: 80px;
      left: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 50px;
      height: 50px;
      background: rgba(24, 24, 24, 0.6);
      /* Fondo oscuro semi-transparente */
      border-radius: 50%;
      transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out, visibility 0.3s ease-in-out;
      opacity: 0;
      visibility: hidden;
      /* Oculto al inicio */
      cursor: pointer;
      backdrop-filter: blur(5px);
      z-index: 1000;
    }

    #btnSubir:hover {
      background: rgba(24, 24, 24, 0.9);
      /* Fondo más oscuro */
      transform: scale(1.1);
    }

    svg {
      stroke: white;
      transition: stroke 0.3s;
    }

    #btnSubir:hover svg {
      stroke: #E63946;
      /* Rojo vibrante en hover */
    }

    .fadeOut {
      opacity: 0 !important;
      visibility: hidden !important;
    }
  </style>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      let btnSubir = document.getElementById("btnSubir");
      let footer = document.querySelector("footer"); // Selecciona el footer

      // Mostrar/ocultar la flecha dependiendo del scroll
      window.addEventListener("scroll", function() {
        if (window.scrollY > 100) {
          btnSubir.style.opacity = "1";
          btnSubir.style.visibility = "visible";
        } else {
          btnSubir.style.opacity = "0";
          btnSubir.style.visibility = "hidden";
        }
      });

      // Intersection Observer para detectar el footer
      let observer = new IntersectionObserver(
        function(entries) {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              btnSubir.classList.add("fadeOut");
            } else {
              btnSubir.classList.remove("fadeOut");
            }
          });
        }, {
          threshold: 0.1
        } // Se activa cuando al menos el 10% del footer es visible
      );

      observer.observe(footer);
    });
  </script>


  <footer id="footer">
    <div class="containerFooter">
      <div class="left section" style="color:azure">
        <h2>Contactanos</h2>
        <div class="contentfo">
          <div class="phone">
            <span class="fas fa-phone-alt"></span>
            <span class="text"> +51 993 207 538</span>
          </div>
          <!-- Correo debajo del teléfono -->
          <div class="email">
            <a href="mailto:coach@lilyramos.com.pe" target="_blank">
              <span class="fas fa-envelope"></span>
            </a>
            <span class="text">coach@lilyramos.com.pe</span>
          </div>
        </div>
      </div>

      <div class="center section">
        <div class="social" style="color:azure">
          <p> Empoderate | Perú</p>
          <p>© 2025-2026 Perú by EMPODERATE </p>
        </div>
      </div>

      <div class="right section" style="color:azure">
        <h2>Redes Sociales</h2>
        <div class="contentfo">
          <div class="social">
            <a href="javascript:void(0);" target="_blank">
              <span class="facebook"><i class="fab fa-facebook-f"></i></span>
            </a>
            <a href="javascript:void(0);" target="_blank">
              <span class="instagram"><i class="fab fa-instagram"></i></span>
            </a>
          </div>
        </div>
        <div class="iconos-flotantes"><!--Se utiliza el whatsappFlotante.css para algun cambio-->
          <div class="icono-circular icono-whatsapp">
            <a href="https://wa.me/993207538?text=Hola,%20quiero%20obtener%20más%20información%20sobre%20los%20talleres%20y/o%20formaciones%20de%20Empodérate." style="color: green;" target="_blank"><span class="fab fa-whatsapp"></span></a>
          </div>
        </div>
        <script>
          // Detecta el evento de scroll
          window.addEventListener('scroll', function() {
            const iconoFlotante = document.querySelector('.iconos-flotantes');

            // Si la página se ha desplazado más de 100px, muestra el ícono
            if (window.scrollY > 100) {
              iconoFlotante.style.opacity = '1';
              iconoFlotante.style.visibility = 'visible';
            } else {
              iconoFlotante.style.opacity = '0';
              iconoFlotante.style.visibility = 'hidden';
            }
          });
        </script>
          
  </footer>

  </div>
  <script src="main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="validacionCorreo.js"></script>
</body>

</html>