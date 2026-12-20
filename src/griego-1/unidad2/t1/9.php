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
  <h2>Verbo eimi, de predicado nominal, intransitivo conjugado en presente, pretérito imperfecto y futuro imperfecto.</h2>

  <p>Este verbo es intransitivo porque su predicado es en función del sujeto o nombre, de ahí <b>nominal</b>, lo que se dice del sujeto sólo es un atributo o cualidad de ese sujeto.</p>

  <p>Hagamos la siguiente actividad, lee cada palabra de la Tabla que se presenta a continuación, en voz alta. Las  oraciones con este verbo se llaman de <b>Predicado Nominal</b>. Las siguientes tablas constituyen el texto didáctico número tres que refiere el verbo <b>εἰμι</b>.</p>

 <table class="table-auto border-collapse border border-slate-400">
      <thead>
        <tr >
          <th colspan="3" class="border border-slate-300 text-xl bg-blue-700 text-white-own text-center">Tabla Verbo εἰμι՛: soy, estoy.</th>
        </tr>
      </thead>

      <tbody>
      <tr>
        <td class="border border-slate-300 text-xl text-center">Presente</td>
        <td class="border border-slate-300 text-xl text-center">Futuro imperfecto</td> 
        <td class="border border-slate-300 text-xl text-center">Pretérito imperfecto</td> 
      </tr>

      <tr>
        <td class="border border-slate-300 text-xl text-center">
          <p><span class="text-purple-500"><b>εíμí</b></span> = soy, estoy </p>
          <p><span class="text-purple-500"><b>εἶ</b></span> = eres estás </p>
          <p><span class="text-purple-500"><b>ἐστí</b></span> = es está</p>
          <p><span class="text-purple-500"><b>ἐσμέν</b></span> = somos, estamos</p>
          <p><span class="text-purple-500"><b>ἐστέ</b></span>= sois, estais</p>
          <p><span class="text-purple-500"><b>εἰσí</b></span> = son, están </p>
        </td> 
      </tr>

      <tr>
        <td class="border border-slate-300 text-xl text-center">
          <p><span class="text-green-500"><b>ἔσομαι </b></span>= seré, estaré  </p>
          <p><span class="text-green-500"><b>ἔσει</b></span> = serás, estarás</p>
          <p><span class="text-green-500"><b>ἔσται</b></span> = será, estará. </p>
          <p><span class="text-green-500"><b>ἐσόμεθα</b></span> = seremos, estaremos.</p>
          <p><span class="text-green-500"><b>ἔσεσθε</b></span> = seréis, estaréis.</p>
          <p><span class="text-green-500"><b>ἔσονται</b></span> = serán, estarán</p>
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
