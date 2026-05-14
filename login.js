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

  function verificarSesionComentarios() {
    const usuarioActivo = localStorage.getItem("usuario");
    const rol = localStorage.getItem("rol");

    // Limpieza automática si hay datos corruptos de pruebas anteriores
    if (usuarioActivo && usuarioActivo.includes("{")) {
        localStorage.clear();
        location.reload();
        return;
    }

    const seccionEscribir = document.getElementById("seccion-escribir-comentario");
    const avisoLogin = document.getElementById("aviso-login-comentario");
    const adminElements = document.querySelectorAll(".solo-admin");

    if (usuarioActivo) {
      if (seccionEscribir) seccionEscribir.style.display = "block";
      if (avisoLogin) avisoLogin.style.display = "none";
      
      if (rol === "admin") {
        adminElements.forEach(el => el.style.display = "block");
      } else {
        adminElements.forEach(el => el.style.display = "none");
      }
    } else {
      if (seccionEscribir) seccionEscribir.style.display = "none";
      if (avisoLogin) avisoLogin.style.display = "block";
      adminElements.forEach(el => el.style.display = "none");
    }
  }

  // Comprobar sesión al cargar
  const usuario = localStorage.getItem("usuario");
  if (usuario && !usuario.includes("{")) {
    if(loginBtn) loginBtn.style.display = "none";
    if(userMenu) userMenu.style.display = "inline-block";
    if(userNameSpan) userNameSpan.textContent = `Bienvenido, ${usuario} `;
  }

  verificarSesionComentarios();

  loginBtn?.addEventListener("click", e => {
    e.preventDefault();
    modal.style.display = "flex";
  });

  close?.addEventListener("click", () => modal.style.display = "none");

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

  form?.addEventListener("submit", e => {
    e.preventDefault();
    const data = new FormData(form);
    let basePath = window.location.pathname.split("/").length > 3 ? "../" : "";
    const url = modo === "login" ? `${basePath}php/login.php` : `${basePath}php/registro.php`;

    fetch(url, { method: "POST", body: data })
      .then(res => modo === "login" ? res.json() : res.text())
      .then(res => {
        if (modo === "registro") {
          if (res === "ok") {
            alert("Registro completado. Ahora inicia sesión.");
            location.reload();
          } else {
            alert("Error en el registro");
          }
          return;
        }

        if (modo === "login") {
          if (res.status === "success") {
            localStorage.setItem("usuario", res.nombre);
            localStorage.setItem("rol", res.rol);
            location.reload(); 
          } else {
            alert("Datos incorrectos");
          }
        }
      })
      .catch(err => console.error("Error:", err));
  });

  logoutBtn?.addEventListener("click", () => {
    localStorage.removeItem("usuario");
    localStorage.removeItem("rol"); 
    location.reload();
  });

  // Comentarios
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