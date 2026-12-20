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
  <h2>Morfología: Flexión, concepto de caso y función</h2>

  <p>Ve, lee y observa el enunciado del artículo en la Tabla A y el enunciado de los trece sustantivos de la Tabla B. Posteriormente, escucha el audio “Enunciado” para que sepas cómo se pronuncian. Primero vamos a ver el enunciado del artículo y luego el de los sustantivos que están a continuación enumerados del 1 al 13. Espero que con el audio sigas la lectura en la pantalla e identifiques la pronunciación de cada uno.</p>
 
  <table class="table-auto border-collapse border border-slate-400">
    <thead>
        <tr >
          <th colspan="3" class="border border-slate-300 text-xl bg-blue-700 text-white-own text-center">Tabla A</th>
        </tr>
        
      </thead> 
    <tbody>

    <tr >
          <th colspan="3" class="border border-slate-300 text-xl text-center">enunciado del artículo <span class="text-blue-700">ὁ</span> , <span class="text-red-700">ἡ</span>, <span class="text-green-700">τό</span> = el, la, lo.</th>
        </tr>

      <tr>
        <td colspan="3" class="border border-slate-300 text-xl text-center"> El enunciado del artículo es el nominativo de los tres géneros: <span class="text-blue-700">masculino</span>, <span class="text-red-700">femenino</span> y <span class="text-green-700">neutro</span>
</td>
           
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center text-blue-700"> ὁ</td>
        <td class="border border-slate-300 text-xl text-center text-red-700"><span class="text-blue-700"> ἡ</span></td>
        <td class="border border-slate-300 text-xl text-center text-green-700"><span class="text-blue-700"> τό</span></td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center">nominativo singular masculino</td>
        <td class="border border-slate-300 text-xl text-center"><span class="text-blue-700">nominativo singular femenino</span></td>
        <td class="border border-slate-300 text-xl text-center">nominativo singular neutro</td>     
      </tr>
    </tbody>
  </table>

  <p>La Tabla B contiene ejemplos de enunciados de las tres declinaciones de sustantivos. </p>

    <table class="table-auto border-collapse border border-slate-400">
    <thead>
        <tr >
          <th colspan="2" class="border border-slate-300 text-xl bg-blue-700 text-white-own text-center">tabla B</th>
        </tr>
      </thead> 
    <tbody>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> 
          <ol>
            <li>ἄνθρωπος, ἀνθρώπου = hombre.</li>
            <li>γυνή, γυναικός = mujer.</li>
            <li>Πύρρα, Πύρρας = Pyrra</li>
            <li>Σοφία, Σοφίας = Sofía</li>
            <li>ἱστορία, ἱστορίας = historia.</li>
            <li>κεφαλή, κεφαλῆς  = cabeza</li>
            <li>σχῆμα, σχήματος = esquema, aspecto.</li>
            <li>ὕστερα, ὑστέρας = matriz, útero</li>
            <li>Πανδώρα, Πανδώρας = Pandora.</li>
            <li>παῖς, παιδός = niño, hijo.</li>
            <li>τόπος, τόπου = lugar</li>
            <li>Δευκαλίων, Δευκαλίωνος = Deucalión</li>
            <li>Θεός, Θεοῦ = Dios</li>
          </ol>
        </td>
        <td class="border border-slate-300 text-xl text-center">
          <p>LEE Y OBSERVA que la palabra en caso nominativo es la primera que aparece, el genitivo viene después siempre.</p>
          <p>LEE Y OBSERVA que la terminación del nominativo cambia en el genitivo, a veces cambia la vocal, otras veces aumenta una consonante.</p>
          <p>Ejemplo:</p>
          <p><span class="text-blue-700"> ἄνθρωπ</span><span class="text-fuchsia-700">ος</span>  la terminación <span class="text-fuchsia-700">-os</span>  en el nominativo cambia en el genitivo <span class="text-blue-700">ἀνθρώπ</span><span class="text-fuchsia-700">-ου</span>  –<span class="text-fuchsia-700">-ου</span></p>
          <p>Se puede pensar que solamente cambió una letra, la s por u, pero esto no es así, por esta razón: en la segunda declinación masculina, la terminación del nominativo singular masculino es siempre (con excepciones) -<span class="text-fuchsia-700">οs</span> y la terminación del genitivo masculino singular es siempre - <span class="text-fuchsia-700">-ου</span>.</p>

          <p>Pero en la tercera declinación, a  veces son varias letras las que aumentan en el genitivo. Ejemplo: <span class="text-blue-700">γυν</span><span class="text-fuchsia-700">ἥ</span>, <span class="text-blue-700">γυν</span><span class="text-fuchsia-700">αικός</span>. En la siguiente lección veremos más detalles y características de ésta, y las demás declinaciones.</p>
        </td>     
      </tr>

      <tr>
        <td class="border border-slate-300 text-xl text-center">
          El diccionario te da el enunciado con el nominativo completo y sólo la terminación del genitivo así:<span class="text-blue-700">ἄνθρωπος, ου</span> = hombre. 
        </td>
        <td class="border border-slate-300 text-xl text-center">¿Te das cuenta de que siempre hay una raíz que no cambia? Los cambios vienen a partir del genitivo y se siguen a través de todos los casos.</td>     
      </tr>
    </tbody>
  </table>

  <p>En esta Unidad 2 te escribimos nominativo y genitivo completos para que veas y visualices los cambios que sufren los sustantivos griegos en su terminación.</p>

   <?php ob_start(); ?>
  <p>Escucha el siguiente audio</p>
  <?php
  $ActividadContent = ob_get_clean();
  renderActividad('u2a2', "Audio enunciado", $ActividadContent);
  ?>

 

</section>
<?php
$content = ob_get_clean();
renderTemplatePage($menuAsignaturaPath, $content);
?>
