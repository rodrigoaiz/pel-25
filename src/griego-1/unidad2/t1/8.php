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
  <h2>Morfología: verbos, concepto de enunciado en verbos</h2>

  <p>En este espacio vamos a recordar a modo de retroalimentación el Concepto de <b>enunciado</b> en los verbos griegos. Te presento algunos verbos vistos. Se enuncian a partir de la 1a persona singular de tiempo presente modo indicativo, pero al verter al español, decimos el verbo como si estuviera en infinitivo. Ejemplos:
</p>

 <table class="table-auto border-collapse border border-slate-400">
    <tbody>
     
      <tr>
        <td class="border border-slate-300 text-xl text-center">
          <p><span class="text-blue-500"><b>ἀποκρίνω</b></span>= preguntar (el diccionario no te dice: pregunto, sino preguntar)</p>
          <p><span class="text-blue-500"><b>γιγνώσκω</b></span>= conocer.</p>
          <p><span class="text-blue-500"><b>λέγω</b></span> = leer, decir.</p>
          <p><span class="text-blue-500"><b>πλάσσω</b></span> = plasmar, construir.</p>
          <p><span class="text-blue-500"><b>θύω</b></span> = sacrificar.</p>
          <p><span class="text-blue-500"><b>διδάσκω</b></span> = enseñar.</p>
          <p><span class="text-blue-500"><b>γαμέω / γαμῶ</b></span> = tomar esposa (el hombre)</p>
          <p><span class="text-blue-500"><b>φεύγω </b></span>= huir</p>
          <p><span class="text-blue-500"><b>κελεύω</b></span> = preguntar.</p>
          <p><span class="text-blue-500"><b>λύω </b></span>=desatar</p>
        </td> 
      </tr>
  
    </tbody>
  </table>

  <p>Ya vimos este verbo en el cuadro de conjugación, aquí sólo es para que visualices mejor lo que estamos hablando.</p>

  <table class="table-auto border-collapse border border-slate-400">
    <tbody>
     
      <tr>
        <td class="border border-slate-300 text-xl text-center">
          <p><span class="text-blue-500"><b>θέλω</b></span> = quiero (aquí el diccionario dice querer, pues con esta persona se presenta)</p>
          <p><span class="text-blue-500"><b>θέλεις</b></span> = quieres</p>
          <p><span class="text-blue-500"><b>θέλει</b></span>= quiere</p>
          <p><span class="text-blue-500"><b>θέλομεν </b></span>= queremos</p>
          <p><span class="text-blue-500"><b>θέλετε </b></span>= quereis/quieren</p>
          <p><span class="text-blue-500"><b>θέλουσι</b></span> = quieren</p>
        </td> 
      </tr>
  
    </tbody>
  </table>

  <p>El infinitivo de este verbo es θέλειν = querer, pero no se presenta así en los diccionarios de griego clásico.</p>

  <p>Te invito a realizar las siguientes actividades del Texto 2.</p>

    <ol class="ol-number">
      <li>Lee con cuidado el texto <i>Deucalión y Pyrra</i> varias veces.</li>
      <li>Busca en un diccionario de griego el enunciado de 5 verbos y escríbelos en tu cuaderno a raya de griego</li>
      <li>Observa las palabras según sus colores.</li>
      <li> Identifica cada palabra, si es un sujeto o un objeto directo, y escríbelas en tu cuaderno. </li>
      <li>Recuerda que el sujeto es el caso nominativo y el objeto directo, el caso acusativo.</li>
      <li>Ya reconoces los verbos por su color rojo, trata de relacionar cada verbo griego con su correspondiente en español.</li>

    </ol>

  <div class="max-w-md mx-auto">
    <?php
  renderImage('g1-u2-mariotto.webp', 'Andrea di mariotto del minga deucalion y pirra studiolo', 'https://picryl.com/media/andrea-di-mariotto-del-minga-deucalion-y-pirra-studiolo-3a917a', ' Foto de Picryl');
  ?>
  </div>

 
 

 

</section>
<?php
$content = ob_get_clean();
renderTemplatePage($menuAsignaturaPath, $content);
?>
