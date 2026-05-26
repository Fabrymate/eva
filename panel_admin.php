<?php include("respaldos/auto_backup.php"); ?>


<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Administrador - Don Porky</title>


<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

:root{
    --primary:#7c3aed;
    --secondary:#ec4899;
    --dark:#111827;
    --card:#ffffff;
    --text:#6b7280;
    --shadow:0 10px 28px rgba(0,0,0,.10);
    --hover:0 18px 38px rgba(0,0,0,.15);
    --radius:18px;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    min-height:100vh;
    background:
    radial-gradient(circle at top right, rgba(124,58,237,.08), transparent 30%),
    radial-gradient(circle at bottom left, rgba(236,72,153,.08), transparent 30%),
    linear-gradient(135deg,#f8fafc,#eef2ff);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

/* CARD PRINCIPAL */
.container{
    width:100%;
    max-width:650px;
    background:var(--card);
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    padding:35px;
    text-align:center;
    transition:.3s;
}

.container:hover{
    transform:translateY(-5px);
    box-shadow:var(--hover);
}

/* TITULO */
h2{
    font-size:32px;
    font-weight:800;
    margin-bottom:5px;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.sub{
    font-size:14px;
    color:var(--text);
    margin-bottom:25px;
}

/* GRID MENU */
.menu{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:12px;
    margin-top:10px;
}

.menu a{
    display:block;
    padding:14px;
    border-radius:14px;
    text-decoration:none;
    color:white;
    font-weight:700;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    box-shadow:0 8px 18px rgba(124,58,237,.18);
    transition:.3s;
}

.menu a:hover{
    transform:translateY(-3px);
    box-shadow:0 14px 28px rgba(236,72,153,.25);
}

/* BOTONES */
form{
    margin-top:25px;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:14px;
    font-weight:800;
    color:white;
    cursor:pointer;
    background:linear-gradient(135deg,#10b981,#059669);
    box-shadow:0 8px 18px rgba(16,185,129,.25);
    transition:.3s;
}

button:hover{
    transform:translateY(-3px);
}

/* RESPONSIVE */
@media(max-width:600px){
    .menu{
        grid-template-columns:1fr;
    }
}
</style>
</head>

<body>

<div class="container">

    <h2>Panel de Administración</h2>
    <div class="sub">Bienvenido, <?php echo Administrador; ?></div>

    <div class="menu">
        <a href="implementaCliente.php">👤 Clientes</a>
        <a href="implementaRestaurante.php">🍔 Restaurantes</a>
        <a href="implementaRepartidor.php">🛵 Repartidores</a>
        <a href="implementaProducto.php">📦 Productos</a>
        <a href="implementaPedido.php">🧾 Pedidos</a>
        <a href="implementaVenta.php">💰 Ventas</a>
    </div>

    <form action="respaldos/backup.php" method="post">
        <button type="submit">💾 Crear Respaldo</button>
    </form>

    
<div class="manuales">

    <a href="manuales/Manuel_ADMIN.pdf"
       target="_blank"
       class="manual-btn">
       📘 Ver Manual
    </a>

    <a href="manuales/Manuel_ADMIN.pdf"
       download
       class="download-btn">
       ⬇ Descargar Manual
    </a>

</div>

</div>

</body>
</html>