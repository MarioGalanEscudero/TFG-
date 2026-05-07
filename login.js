document.addEventListener("DOMContentLoaded", () => {

  const modal = document.getElementById("loginModal");
  const loginBtn = document.getElementById("loginBtn");
  const close = document.querySelector(".close");
  const form = document.getElementById("loginForm");
  const title = document.getElementById("modalTitle");
  const submitBtn = document.getElementById("submitBtn");
  const switchLink = document.getElementById("switchToRegister");
  const campoNombre = document.getElementById("campoNombre");

  const userMenu = document.getElementById("userMenu");
  const userNameSpan = document.getElementById("userName");
  const logoutBtn = document.getElementById("logoutBtn");

  let modo = "login";

  // Función para mostrar u ocultar el formulario según si hay usuario
  // LA HEMOS MOVIDO PARA QUE BUSQUE LOS ELEMENTOS CADA VEZ QUE SE LLAMA
  function verificarSesionComentarios() {
    const seccionEscribir = document.getElementById("seccion-escribir-comentario");
    const avisoLogin = document.getElementById("aviso-login-comentario");
    const usuarioActivo = localStorage.getItem("usuario");

    if (usuarioActivo) {
      if (seccionEscribir) seccionEscribir.style.display = "block";
      if (avisoLogin) avisoLogin.style.display = "none";
    } else {
      if (seccionEscribir) seccionEscribir.style.display = "none";
      if (avisoLogin) avisoLogin.style.display = "block";
    }
  }

  // Comprobar si hay usuario en localStorage al cargar la página
  const usuario = localStorage.getItem("usuario");
  if (usuario) {
    if(loginBtn) loginBtn.style.display = "none";
    if(userMenu) userMenu.style.display = "inline-block";
    if(userNameSpan) userNameSpan.textContent = `Bienvenido, ${usuario} `;
  }

  // Ejecutar verificación de comentarios al cargar
  verificarSesionComentarios();

  // Abrir modal al hacer clic
  loginBtn?.addEventListener("click", e => {
    e.preventDefault();
    modal.style.display = "flex";
  });

  // Cerrar modal
  close?.addEventListener("click", () => modal.style.display = "none");

  // Cambiar entre login / registro
  switchLink?.addEventListener("click", e => {
    e.preventDefault();
    if (modo === "login") {
      modo = "registro";
      title.textContent = "Registrarse";
      submitBtn.textContent = "Registrarse";
      switchLink.textContent = "Inicia sesión";
      campoNombre.style.display = "block";
    } else {
      modo = "login";
      title.textContent = "Iniciar sesión";
      submitBtn.textContent = "Iniciar sesión";
      switchLink.textContent = "Regístrate";
      campoNombre.style.display = "none";
    }
  });

  // Enviar formulario (Login o Registro)
  form?.addEventListener("submit", e => {
    e.preventDefault();
    const data = new FormData(form);

    let basePath = "";
    if (window.location.pathname.split("/").length > 3) {
      basePath = "../";
    }

    const url = modo === "login"
      ? `${basePath}php/login.php`
      : `${basePath}php/registro.php`;

    fetch(url, { method: "POST", body: data })
      .then(res => res.text())
      .then(res => {
        if (res === "ok" && modo === "registro") {
          modo = "login";
          title.textContent = "Iniciar sesión";
          submitBtn.textContent = "Iniciar sesión";
          switchLink.textContent = "Regístrate";
          campoNombre.style.display = "none";
          form.reset();
          alert("Registro completado. Ahora inicia sesión.");
          return;
        }

        if (res !== "error" && modo === "login") {
          localStorage.setItem("usuario", res);
          if(loginBtn) loginBtn.style.display = "none";
          if(userMenu) userMenu.style.display = "inline-block";
          if(userNameSpan) userNameSpan.textContent = `Bienvenido, ${res} `;
          modal.style.display = "none";
          
          // --- ESTO ES CLAVE ---
          // Forzamos la actualización de la vista de comentarios
          verificarSesionComentarios();
        }

        if (res === "error") {
          alert("Datos incorrectos o correo ya registrado");
        }
      });
  });

  // Cerrar sesión
  logoutBtn?.addEventListener("click", () => {
    localStorage.removeItem("usuario");
    if(userMenu) userMenu.style.display = "none";
    if(loginBtn) loginBtn.style.display = "inline-block";
    verificarSesionComentarios();
  });

  // Capturar el envío del comentario
  const formComentario = document.getElementById("formComentario");
  formComentario?.addEventListener("submit", e => {
    e.preventDefault();
    const formData = new FormData(formComentario);
    formData.append("usuario_nombre", localStorage.getItem("usuario"));

    let basePath = window.location.pathname.split("/").length > 3 ? "../" : "";

    fetch(`${basePath}php/guardar_comentario.php`, {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(datos => {
        if (datos === "ok") {
          location.reload(); 
        } else {
          alert("Error al publicar el comentario");
        }
      });
  });

});