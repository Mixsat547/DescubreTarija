document.addEventListener("DOMContentLoaded", function () {
  // ---- Menu hamburguesa ----
  var btnMenu = document.getElementById("btnMenu");
  var menu = document.getElementById("menu");

  if (btnMenu && menu) {
    btnMenu.addEventListener("click", function () {
      var abierto = menu.classList.toggle("abierto");
      btnMenu.setAttribute("aria-expanded", abierto);
    });
  }

  // ---- Animacion al desplazarse ----
  var items = document.querySelectorAll(".reveal");

  if ("IntersectionObserver" in window) {
    var obs = new IntersectionObserver(
      function (es) {
        es.forEach(function (e) {
          if (e.isIntersecting) {
            e.target.classList.add("visible");
            obs.unobserve(e.target);
          }
        });
      },
      { threshold: 0.15 },
    );

    items.forEach(function (i) {
      obs.observe(i);
    });
  } else {
    items.forEach(function (i) {
      i.classList.add("visible");
    });
  }

  // ---- Pestanas (atractivos) ----
  var tabs = document.querySelectorAll(".tab");

  tabs.forEach(function (t) {
    t.addEventListener("click", function () {
      tabs.forEach(function (x) {
        x.classList.remove("activo");
      });

      document.querySelectorAll(".panel").forEach(function (p) {
        p.classList.remove("activo");
      });

      t.classList.add("activo");

      var panel = document.getElementById(t.dataset.tab);

      if (panel) {
        panel.classList.add("activo");
      }
    });
  });

  // ---- Ventana modal ----
  var modal = document.getElementById("modal");

  if (modal) {
    document.querySelectorAll(".btn-modal").forEach(function (b) {
      b.addEventListener("click", function () {
        document.getElementById("modalTitulo").textContent = b.dataset.titulo;
        document.getElementById("modalTexto").textContent = b.dataset.texto;
        modal.hidden = false;
      });
    });

    var cerrarModal = document.getElementById("cerrarModal");

    if (cerrarModal) {
      cerrarModal.addEventListener("click", function () {
        modal.hidden = true;
      });
    }

    modal.addEventListener("click", function (e) {
      if (e.target === modal) {
        modal.hidden = true;
      }
    });
  }

  // ---- Lightbox (galeria) ----
  var lb = document.getElementById("lightbox");

  if (lb) {
    var fotos = Array.from(document.querySelectorAll("#galeria img"));
    var actual = 0;

    var lbImg = document.getElementById("lbImg");
    var lbTxt = document.getElementById("lbTxt");

    function mostrar(i) {
      if (fotos.length === 0) {
        return;
      }

      actual = (i + fotos.length) % fotos.length;

      lbImg.src = fotos[actual].src;
      lbImg.alt = fotos[actual].alt;
      lbTxt.textContent = fotos[actual].alt;
    }

    fotos.forEach(function (f, i) {
      f.addEventListener("click", function () {
        mostrar(i);
        lb.hidden = false;
      });
    });

    var lbCerrar = document.getElementById("lbCerrar");
    var lbPrev = document.getElementById("lbPrev");
    var lbNext = document.getElementById("lbNext");

    if (lbCerrar) {
      lbCerrar.addEventListener("click", function () {
        lb.hidden = true;
      });
    }

    if (lbPrev) {
      lbPrev.addEventListener("click", function () {
        mostrar(actual - 1);
      });
    }

    if (lbNext) {
      lbNext.addEventListener("click", function () {
        mostrar(actual + 1);
      });
    }

    lb.addEventListener("click", function (e) {
      if (e.target === lb) {
        lb.hidden = true;
      }
    });

    document.addEventListener("keydown", function (e) {
      if (lb.hidden) {
        return;
      }

      if (e.key === "Escape") {
        lb.hidden = true;
      }

      if (e.key === "ArrowLeft") {
        mostrar(actual - 1);
      }

      if (e.key === "ArrowRight") {
        mostrar(actual + 1);
      }
    });
  }

  // ---- Validacion del formulario ----
  var form = document.getElementById("formContacto");

  if (form) {
    function marcar(campo, msg) {
      var cont = campo.closest(".campo");

      cont.querySelector(".error").textContent = msg;

      cont.classList.toggle("invalido", msg !== "");
      cont.classList.toggle("valido", msg === "");

      return msg === "";
    }

    // Reglas de validacion
    var reglas = {
      nombres: function (el) {
        var v = el.value.trim();

        if (!v) return "Los nombres son obligatorios.";
        if (v.length < 2) return "Ingrese al menos 2 caracteres.";
        if (!/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/.test(v))
          return "Solo se permiten letras.";

        return "";
      },

      apellido_paterno: function (el) {
        var v = el.value.trim();

        if (!v) return "El apellido paterno es obligatorio.";
        if (v.length < 2) return "Ingrese al menos 2 caracteres.";
        if (!/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/.test(v))
          return "Solo se permiten letras.";

        return "";
      },

      apellido_materno: function (el) {
        var v = el.value.trim();

        if (!v) return "El apellido materno es obligatorio.";
        if (v.length < 2) return "Ingrese al menos 2 caracteres.";
        if (!/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]+$/.test(v))
          return "Solo se permiten letras.";

        return "";
      },

      correo: function (el) {
        var v = el.value.trim();

        if (!v) return "El correo es obligatorio.";
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v))
          return "Formato de correo no válido.";

        return "";
      },

      telefono: function (el) {
        var v = el.value.trim();

        if (!v) return "El teléfono es obligatorio.";
        if (!/^[2-7]\d{7}$/.test(v))
          return "Ingrese 8 dígitos (ej.: 71234567).";

        return "";
      },

      motivo: function (el) {
        return el.value ? "" : "Seleccione un motivo.";
      },

      mensaje: function (el) {
        var v = el.value.trim();

        if (!v) return "El mensaje es obligatorio.";
        if (v.length < 20)
          return "Mínimo 20 caracteres (faltan " + (20 - v.length) + ").";

        return "";
      },
    };

    // Validar campos mientras se escribe
    Object.keys(reglas).forEach(function (n) {
      var el = form.elements[n];

      var ev = el.tagName === "SELECT" ? "change" : "input";

      el.addEventListener(ev, function () {
        marcar(el, reglas[n](el));
      });

      el.addEventListener("blur", function () {
        marcar(el, reglas[n](el));
      });
    });

    // Contador de caracteres
    form.elements["mensaje"].addEventListener("input", function (e) {
      document.getElementById("contador").textContent =
        e.target.value.length + " caracteres";
    });

    // Validar todos los campos
    function validarTodo() {
      var ok = true;
      var primero = null;

      Object.keys(reglas).forEach(function (n) {
        var el = form.elements[n];

        if (!marcar(el, reglas[n](el))) {
          ok = false;

          if (!primero) {
            primero = el;
          }
        }
      });

      // Validar como nos conocio
      var medio = form.querySelector("input[name=medio]:checked");
      var rEl = form.querySelector("input[name=medio]");

      if (!marcar(rEl, medio ? "" : "Seleccione una opcion.")) {
        ok = false;

        if (!primero) {
          primero = rEl;
        }
      }

      // Validar aceptacion
      var ac = form.elements["acepto"];

      if (!marcar(ac, ac.checked ? "" : "Debe aceptar para continuar.")) {
        ok = false;

        if (!primero) {
          primero = ac;
        }
      }

      if (primero) {
        primero.focus();
      }

      return ok;
    }

    // Validar radio y checkbox al cambiar
    form.querySelectorAll("input[name=medio], #acepto").forEach(function (el) {
      el.addEventListener("change", function () {
        if (el.name === "medio") {
          var seleccionado = form.querySelector("input[name=medio]:checked");
          var radio = form.querySelector("input[name=medio]");

          marcar(radio, seleccionado ? "" : "Seleccione una opcion.");
        } else {
          marcar(el, el.checked ? "" : "Debe aceptar para continuar.");
        }
      });
    });

    // ---- Envio real a PHP y MySQL ----
    form.addEventListener("submit", function (e) {
      if (!validarTodo()) {
        e.preventDefault();

        var exito = document.getElementById("exito");

        if (exito) {
          exito.hidden = true;
        }
      }
    });
  }
});
