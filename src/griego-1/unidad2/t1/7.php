<?php
include '../../../config.php';
include PATH_INCLUDE . 'TemplatePages.php';
include PATH_INCLUDE . 'ActividadIframe.php';
include PATH_INCLUDE . 'Videos.php';
include PATH_INCLUDE . 'ImagenPie.php';
include PATH_INCLUDE . 'ActividadH5P.php';
$urlPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$menuAsignaturaPath = getMenuAsignaturaPath($urlPath);
ob_start();
?>
<section>

  <p>Continuamos con la tabla Enunciado del verbo griego en <b>ω</b></p>

 <table class="table-auto border-collapse border border-slate-400">
    <tbody>
      <tr>
        <td class="border border-slate-300 text-xl text-center text-cyan-400">Enunciado del verbo griego en ω</td>
             
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> En cualquier diccionario de griego clásico, el verbo griego siempre se presenta en 1a. persona del singular en presente de indicativo y debe dar el significado así:</td>
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center">
          <p><b>ἀφανίζω</b> = desaparezco, destruyo.</p>
          <p><b>γαμέω / γαμῶ</b> = tomo esposa (el hombre).</p>
          <p><b>εἰσβαίνω</b> = entro.</p>
          <p><b>θέλω</b> = quiero</p>
          <p><b>πλάσσω / πλάττω</b> = plasmo, modelo…</p>
        </td> 
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-centee">Pero no te da la 1a persona del singular, sino que te da el significado en infinitivo según el español así:</td>
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center">
          <p><b>ἀφανίζω</b> = desaparecer, destruir.</p>
          <p><b>γαμέω / γαμῶ</b> = tomar esposa (el hombre).</p>
          <p><b>εἰσβαίνω</b> = subir, entrar, embarcarse.</p>
          <p><b>θέλω</b> = querer</p>
          <p><b>πλάσσω / πλάττω</b> = plasmar</p>
        </td> 
      </tr>
      
    </tbody>
  </table>

  <p>Observa que cada uno de estos verbos aparece en el texto. Fíjate en su terminación para que veas en qué persona están conjugados en el texto griego.</p>

  <?php ob_start(); ?>
  <p>Te invito a realizar un juego de memoria llamado “<b>Memorama de Morfología Verbal</b>”. Vamos a jugar un poco para ver cuánto aprendimos sobre la conjugación de  verbos en omega en presente de indicativo en el Texto 2 Deucalión y Pyrra y el Diluvio y el CUADRO DE CONJUGACIÓN VERBAL. Revisa cuantas veces necesites el cuadro de conjugación verbal y el texto 2 para resolver este juego.</p>
  <?php
  $ActividadContent = ob_get_clean();
  renderActividadH5P('u2a1', "Memorama de Morfología Verbal", $ActividadContent);
  ?>

 
 

 

</section>
<?php
$content = ob_get_clean();
renderTemplatePage($menuAsignaturaPath, $content);
?>
