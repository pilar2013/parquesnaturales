<?php
function post($key, $default = "") {
    return $_POST[$key] ?? $default;
}

$nombre = post('nombre', "Parques de España");
$descripcion = post('descripcion', "Descubre la naturaleza");
$quienes = post('quienes', "Somos una web dedicada a los parques naturales de España.");
$logo = post('logo', "imagenes/logo2.png");
$color = post('color', "#2c7a7b");
$fuente = post('fuente', "Playfair Display");
$modo = post('modo', "claro");

$esPost = $_SERVER['REQUEST_METHOD'] === 'POST';

$mostrar_logo = $esPost ? isset($_POST['mostrar_logo']) : true;
$mostrar_quienes = $esPost ? isset($_POST['mostrar_quienes']) : true;
$mostrar_galeria = $esPost ? isset($_POST['mostrar_galeria']) : true;
$mostrar_contacto = $esPost ? isset($_POST['mostrar_contacto']) : true;

$fondo = ($modo == "oscuro") ? "#121212" : "#f5f5f5";
$texto = ($modo == "oscuro") ? "#ffffff" : "#222";
$card = ($modo == "oscuro") ? "#1e1e1e" : "#ffffff";

$logo_final = $logo ?: "imagenes/logo2.png";

$fuente_google = str_replace(' ', '+', $fuente);

$carpeta = "imagenes/";
$imagenes = [];

if (is_dir($carpeta)) {
    $archivos = scandir($carpeta);
    foreach ($archivos as $archivo) {
        if (preg_match('/^sierra.*\.(jpg|jpeg|png|webp)$/i', $archivo)) {
            $imagenes[] = $carpeta . $archivo;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Configurador Web</title>

<link href="https://fonts.googleapis.com/css2?family=<?php echo $fuente_google; ?>:wght@400;600;700&display=swap" rel="stylesheet">

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: <?php echo htmlspecialchars($fuente); ?>,sans-serif;
    background: <?php echo $fondo; ?>;
    color: <?php echo $texto; ?>;
}

header {
    text-align: center;
    padding: 30px;
    background: <?php echo $color; ?>;
    color: white;
}

header img {
    width: 110px;
    height: 110px;
    object-fit: cover;
    border-radius: 50%;
}

.container {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 20px;
    max-width: 1200px;
    margin: 20px 0 20px 40px;
    padding: 10px;
    align-items: start;
}

form {
    background: <?php echo $card; ?>;
    padding: 20px;
    border-radius: 10px;
    position: sticky;
    top: 10px;
    max-height: calc(100vh - 20px);
    overflow-y: auto;
}

input, select, textarea {
    width: 100%;
    margin-bottom: 10px;
    padding: 8px;
    display: block;
}

textarea {
    resize: vertical;
}

button {
    width: 100%;
    background: <?php echo $color; ?>;
    color: white;
    padding: 10px;
    border: none;
    cursor: pointer;
}

main {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

section {
    background: <?php echo $card; ?>;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
}

.galeria {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 12px;
}

.galeria img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    border-radius: 10px;
}

.checks {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 10px;
}

.check-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 12px;
    border-radius: 10px;
    background: rgba(255,255,255,0.06);
    gap: 10px;
}

.check-item span {
    font-size: 14px;
    line-height: 1;
}

.check-item input[type="checkbox"] {
    width: 18px;
    height: 18px;
    margin: 0;
    accent-color: <?php echo $color; ?>;
    flex-shrink: 0;
}

</style>
</head>

<body>

<header>
<?php if ($mostrar_logo): ?>
<img src="<?php echo htmlspecialchars($logo_final); ?>">
<?php endif; ?>

<h1><?php echo htmlspecialchars($nombre); ?></h1>
<p><?php echo htmlspecialchars($descripcion); ?></p>
</header>

<div class="container">

<form method="POST">
<h2>Configuración</h2>

<label>Logo:</label>
<input type="text" name="logo" value="<?php echo htmlspecialchars($logo); ?>">

<label>Nombre:</label>
<input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>">

<label>Descripción:</label>
<textarea name="descripcion"><?php echo htmlspecialchars($descripcion); ?></textarea>

<label>Quiénes somos:</label>
<textarea name="quienes"><?php echo htmlspecialchars($quienes); ?></textarea>

<h3>Visibilidad</h3>

<div class="checks">

<label class="check-item">
    <span>Logo</span>
    <input type="checkbox" name="mostrar_logo" <?php echo $mostrar_logo ? "checked" : ""; ?>>
</label>

<label class="check-item">
    <span>Quiénes</span>
    <input type="checkbox" name="mostrar_quienes" <?php echo $mostrar_quienes ? "checked" : ""; ?>>
</label>

<label class="check-item">
    <span>Galería</span>
    <input type="checkbox" name="mostrar_galeria" <?php echo $mostrar_galeria ? "checked" : ""; ?>>
</label>

<label class="check-item">
    <span>Contacto</span>
    <input type="checkbox" name="mostrar_contacto" <?php echo $mostrar_contacto ? "checked" : ""; ?>>
</label>

</div>

<h3>Estilo</h3>

<input type="color" name="color" value="<?php echo $color; ?>">


<select name="fuente">
    <option value="Playfair Display" <?php echo ($fuente == "Playfair Display") ? "selected" : ""; ?>>
        Playfair Display
    </option>

    <option value="Poppins" <?php echo ($fuente == "Poppins") ? "selected" : ""; ?>>
        Poppins
    </option>

    <option value="Roboto" <?php echo ($fuente == "Roboto") ? "selected" : ""; ?>>
        Roboto
    </option>

    <option value="Montserrat" <?php echo ($fuente == "Montserrat") ? "selected" : ""; ?>>
        Montserrat
    </option>
</select>

<select name="modo">
<option value="claro">Claro</option>
<option value="oscuro">Oscuro</option>
</select>

<button>Aplicar</button>
</form>

<main>

<?php if ($mostrar_quienes): ?>
<section>
<h2>Quiénes somos</h2>
<p><?php echo htmlspecialchars($quienes); ?></p>
</section>
<?php endif; ?>

<?php if ($mostrar_galeria): ?>
<section>
<h2>Galería</h2>
<div class="galeria">
<?php foreach ($imagenes as $img): ?>
<img src="<?php echo $img; ?>">
<?php endforeach; ?>
</div>
</section>
<?php endif; ?>

<?php if ($mostrar_contacto): ?>
<section>
<h2>Contacto</h2>
<p>Email: contacto@email.com</p>
</section>
<?php endif; ?>

</main>

</div>

</body>
</html>
