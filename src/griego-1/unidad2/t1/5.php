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
  <h2>Investigación sobre La Atlántida</h2>

  <p>La <b>Atlántida</b>, según Apolodoro y Platón, era una isla que se hundió en un cataclismo o diluvio. La parte terrestre de la isla es llamada Atlántida, la parte acuosa es el Océano Atlántico. Atlas, Atlantidos: gigante, es el hijo varón de un dios, y Atalanta, Atalantidos: giganta, es el nombre de la hija, de quien toma el nombre la isla. Este tema lo retomaremos más adelante, pero lo puedes ir revisando desde ahora</p>

  <p>Investiga en el libro <b><i>Biblioteca Mitológica</i></b> de Apolodoro y en los <b><i>Diálogos</i></b> de Platón este mito. </p>

  <?php
  renderVideoIframe('KkF8SYZjLLY', 'Atlántida, el continente perdido – INEXPLICABLE');
  ?>

<div class="max-w-md mx-auto">
   <?php
  renderImage('g1-u2-atlantida.webp', 'Imagen de Anonymmous-21');
  ?>
</div>

<p>Estos dibujos son representaciones, desde diversas perspectivas, que se han diseñado sobre la Atlántida según la descripción que ha dado Platón. No son imágenes reales dado que se refieren a un mito. </p>

 
 

 

</section>
<?php
$content = ob_get_clean();
renderTemplatePage($menuAsignaturaPath, $content);
?>
