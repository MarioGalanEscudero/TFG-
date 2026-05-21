<?php
include("conexion.php");

$id = $_GET['id'] ?? 0;
$id = intval($id);

$stmt = $conn->prepare("SELECT * FROM noticias WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$noticia = $result->fetch_assoc();

if (!$noticia) {
    echo "Noticia no encontrada.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title><?= $noticia['titulo'] ?></title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="preload" href="../style.css" as="style">
<link rel="stylesheet" href="../style.css">

<style>
/*  BOTÓN VOLVER */
.breadcrumb {
  max-width: 800px;
  margin: 30px auto 0 auto;
}

.btn-volver {
  text-decoration: none;
  color: #555;
  font-weight: 500;
  font-size: 14px;
  transition: 0.3s;
}

.btn-volver:hover {
  color: #000;
}

/*  NOTICIA  */
.noticia-completa {
  max-width: 800px;
  margin: 20px auto 50px auto;
  background: white;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  animation: fadeIn 0.4s ease-in-out;
}

.noticia-completa h1 {
  font-size: 28px;
  margin-bottom: 20px;
}

.noticia-completa img {
  width: 100%;
  height: auto;
  margin-bottom: 20px;
  border-radius: 6px;
}

.noticia-completa p, 
.contenido-noticia p {
  margin-bottom: 15px;
  line-height: 1.6;
  font-size: 16px;
}

/* COMENTARIOS  */
.comentarios-toggle {
  max-width: 800px;
  margin: 20px auto;
  background: #1a1a1a;
  color: white;
  padding: 15px 25px;
  border-radius: 8px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  cursor: pointer;
  transition: 0.3s;
  border-left: 5px solid #e21b1b;
}

.comentarios-toggle:hover {
  background: #2a2a2a;
}

.comentarios-toggle i {
  transition: transform 0.3s ease;
}

.comentarios-toggle.abierto #flechaComentarios {
  transform: rotate(180deg);
}

.contenedor-comentarios {
    max-width: 800px;
    margin: -10px auto 50px auto;
    background: #f9f9f9;
    padding: 20px;
    border-radius: 0 0 8px 8px;
    border: 1px solid #ddd;
    border-top: none;
    display: none;
}

.contenedor-comentarios h3 {
  border-bottom: 2px solid #e21b1b;
  padding-bottom: 10px;
  margin-bottom: 20px;
}

/* Formulario */
#formComentario textarea {
  width: 100%;
    height: 100px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    resize: none;
    font-family: inherit;
    margin-bottom: 10px;
    box-sizing: border-box; 
    display: block;
}

#btnPublicar {
  background: #e21b1b;
  color: white;
  border: none;
  padding: 10px 25px;
  border-radius: 5px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}

#btnPublicar:hover {
  background: #b11515;
}

/* Estilo de cada comentario */
.comentario {
  background: white;
  padding: 15px;
  border-radius: 8px;
  margin-top: 15px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.comentario-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
  font-size: 14px;
}

.comentario-header strong {
  color: #e21b1b;
}

.comentario-header span {
  color: #888;
}

/* aviso inicio sesión" */
#aviso-login-comentario {
    background-color: #fff4f4;
    border: 1px dashed #e21b1b;
    padding: 20px;
    text-align: center;
    border-radius: 8px;
    margin: 20px 0;
}

#aviso-login-comentario p {
    color: #333;
    font-weight: 500;
    margin: 0;
}

#aviso-login-comentario a {
    color: #e21b1b;
    text-decoration: none;
    font-weight: 900;
    text-transform: uppercase;
    border-bottom: 2px solid transparent;
    transition: 0.3s;
}

#aviso-login-comentario a:hover {
    border-bottom: 2px solid #e21b1b;
    letter-spacing: 1px;
}

footer {
  margin-top: auto;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>

<header>
    <div class="logo">
      <a href="../index.html" style="color: inherit; text-decoration: none;">MSC</a>
    </div>
    <h1><a href="../index.html" style="color:white; text-decoration:none;">MultiSport Connect</a></h1>
    <div class="auth">
      <!-- Botón login -->
      <a href="#" id="loginBtn"><i class="fas fa-user-circle"></i> Iniciar sesión</a>
      <!-- Menú de usuario -->
      <div id="userMenu" class="user-menu" style="display:none">
        <span id="userName"><i class="fas fa-user"></i> Usuario</span>
        <div class="dropdown">
          <a href="../admin_noticias.php" class="dropdown-btn solo-admin" style="text-decoration:none; color:#e21b1b; border-bottom:1px solid #eee; 
                text-align: left; box-sizing: border-box; width: 100%; font-family: inherit;">Panel Admin</a>
          <button id="logoutBtn" class="dropdown-btn">Cerrar sesión</button>
        </div>
      </div>
    </div>
  </header>

<main>

  <!-- BOTÓN VOLVER -->
  <div class="breadcrumb">
    <a href="javascript:history.back()" class="btn-volver">
      <i class="fas fa-arrow-left"></i> Volver
    </a>
  </div>

  <!-- CONTENIDO NOTICIA -->
  <article class="noticia-completa">
    <h1><?= $noticia['titulo'] ?></h1>
    <img src="<?= $noticia['imagen'] ?>" alt="<?= $noticia['titulo'] ?>">
    <p><?= $noticia['descripcion'] ?></p>
    <div class="contenido-noticia">
      <?= $noticia['contenido'] ?>
    </div>
  </article>
  <!-- Comentarios -->
  <div class="comentarios-toggle" id="toggleComentarios">
    <span><i class="fas fa-comments"></i> Ver comentarios</span>
    <i class="fas fa-chevron-down" id="flechaComentarios"></i>
</div>

<section class="contenedor-comentarios" id="seccionComentarios" style="display: none;">
    <div id="seccion-escribir-comentario">
        <form id="formComentario">
            <input type="hidden" name="noticia_id" value="<?= $id ?>">
            <textarea name="texto" id="textoComentario" placeholder="Escribe tu opinión..." required></textarea>
            <button type="submit" id="btnPublicar">Publicar comentario</button>
        </form>
    </div>

    <div id="aviso-login-comentario" style="display: none;">
        <p>Debes <a href="#" onclick="document.getElementById('loginBtn').click()">iniciar sesión</a> para comentar.</p>
    </div>

    <div id="lista-comentarios">
        <?php
        $sql_comentarios = "SELECT c.texto, c.fecha, u.nombre 
                            FROM comentarios c 
                            JOIN usuarios u ON c.usuario_id = u.id 
                            WHERE c.noticia_id = ? 
                            ORDER BY c.fecha DESC";
        $stmt_c = $conn->prepare($sql_comentarios);
        $stmt_c->bind_param("i", $id);
        $stmt_c->execute();
        $res_c = $stmt_c->get_result();

        if ($res_c->num_rows > 0):
            while ($com = $res_c->fetch_assoc()): ?>
                <div class="comentario">
                    <div class="comentario-header">
                        <strong><i class="fas fa-user"></i> <?= htmlspecialchars($com['nombre']) ?></strong>
                        <span><?= date("d/m/Y H:i", strtotime($com['fecha'])) ?></span>
                    </div>
                    <p><?= nl2br(htmlspecialchars($com['texto'])) ?></p>
                </div>
            <?php endwhile;
        else: ?>
            <p id="sin-comentarios">Aún no hay comentarios. ¡Sé el primero!</p>
        <?php endif; ?>
    </div>
</section>

</main>

<footer>
    <p>© 2026 MultiSport Connect</p>
    <p>Noticias deportivas | Resultados | Clasificaciones | <a href="mailto:multisportconnect2026@gmail.com" style="color: inherit; text-decoration: none; font-weight: bold;">Contacto</a></p>
    <div class="social-footer">
      <span class="social-text">Síguenos en</span>

      <div class="social-icons">
        <a href="https://x.com/MultiSportTFG" target="_blank" rel="noopener noreferrer"><img src="../img/rrss/x.png" alt="X"></a>
        <a href="https://www.instagram.com/multisportconnect2026/" target="_blank" rel="noopener noreferrer"><img src="../img/rrss/instagram.png" alt="Instagram"></a>
        <a href="https://www.tiktok.com/@multisportconnecttfg" target="_blank" rel="noopener noreferrer"><img src="../img/rrss/tiktok.png" alt="TikTok"></a>
        <a href="https://www.youtube.com/@MultisportConnect" target="_blank" rel="noopener noreferrer"><img src="../img/rrss/youtube.png" alt="YouTube"></a>
      </div>
    </div>
</footer>

<!-- Modal -->
<div id="loginModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h2 id="modalTitle">Iniciar sesión</h2>
    <form id="loginForm">
      <input type="text" name="nombre" placeholder="Nombre" id="campoNombre" style="display:none">
      <input type="email" name="correo" placeholder="Correo electrónico" required>
      <input type="password" name="password" placeholder="Contraseña" required>
      <button type="submit" id="submitBtn">Iniciar sesión</button>
    </form>
    <p class="switch">
      ¿No tienes cuenta?
      <a href="#" id="switchToRegister">Regístrate</a>
    </p>
  </div>
</div>

<!-- Desplegable -->
<script>
document.getElementById('toggleComentarios')?.addEventListener('click', function() {
    const seccion = document.getElementById('seccionComentarios');
    const toggle = this;

    if (seccion.style.display === "none" || seccion.style.display === "") {
        seccion.style.display = "block";
        toggle.classList.add('abierto');
    } else {
        seccion.style.display = "none";
        toggle.classList.remove('abierto');
    }
});
</script>

<script src="../login.js"></script>

</body>
</html>