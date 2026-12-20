<?php
include '../../../config.php';
include PATH_INCLUDE . 'TemplatePages.php';
include PATH_INCLUDE . 'ActividadIframe.php';
include PATH_INCLUDE . 'Videos.php';
include PATH_INCLUDE . 'ImagenPie.php';
$urlPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$menuAsignaturaPath = getMenuAsignaturaPath($urlPath);
ob_start();
?>
<section>
  <h2>Bienvenida a la unidad 2</h2>

    <?php
    renderVideoIframe('jnJb09KBJ-I', 'Bienvenida a la unidad 1.');
    ?>


  <?php ob_start(); ?>
  <p>Para comenzar, vamos a realizar  un sencillo ejercicio que te permitirá autoevaluarte, así puedes saber cómo están tus conocimientos sobre los contenidos de esta unidad en particular.</p>
  <?php
  $ActividadContent = ob_get_clean();
  renderActividad('u2a1', "Cuestionario de autoevaluación  diagnóstica Unidad 2", $ActividadContent);
  ?>

</section>
<?php
$content = ob_get_clean();
renderTemplatePage($menuAsignaturaPath, $content);
?>
