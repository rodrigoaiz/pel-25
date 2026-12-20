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

  <p>Bienvenidos a la Unidad 2, en esta pantalla les presentó algunos ejemplos de fragmentos de textos que revisaremos a lo largo del contenido de esta unidad. Iniciamos con tres textos:</p>

  <p>Fragmento del texto uno se refiere a un texto original que presenta el verbo <span class="text-blue-600">εỉμί (eimi)</span>. Este texto original pertenece a la <b><i>Teoría de los humores</i></b> de Hipócrates (s.VI a. C. ). </p>

  <p>Fragmento del texto dos que se refiere a un texto original que presenta verbos en ω (omega) conjugado en tiempo presente de modo indicativo activo. Este texto es <b><i>Deucalión y Pyrra</i></b> de Apolodoro, Biblioteca Mitológica I, 7,2</p>

  <p>El texto tres es didáctico porque lo constituye una tabla que presenta la conjugación de este verbo <span class="text-blue-600">εỉμί (eimi)</span> , que es verbo estativo o atributivo. No es un verbo transitivo. Está conjugado en tiempo presente, en tiempo pretérito imperfecto y en tiempo futuro de modo indicativo. Este texto didáctico es elaborado por la Mtra. Irma Moreno, diferente a los dos anteriores que son textos originales. </p>

  <p>Nota - Puedes tomar el siguiente párrafo como una ficha bibliográfica. </p>

  <div class="max-w-md mx-auto">
   <?php
  renderImage('g1-u2-mmd.jpg', 'Foto de Mdd', 'https://upload.wikimedia.org/wikipedia/commons/d/d2/Hippocrates_Light.JPG?utm_source=es.wikipedia.org&utm_campaign=index&utm_content=original','wikimedia commons');
  ?>
  </div>

  <p>En el siguiente texto que te presentamos se encuentra un fragmento del texto original “Acerca de la Teoría de la Humores” de Hipócrates. Se presenta una tabla con el contenido en griego y en español. Se han utilizado colores para ayudarte a diferenciar lo siguiente: </p>

  <ol>
    <li>Los verbos se encuentra en color rojo</li>
    <li>Las particula y nexos se encuentran en color negro</li>
    <li>El resto de las palabras, que están en colores diversos como azul, verde, rosa, amarillo, corresponden a sustantivos y adjetivos. Son las mismas palabras en griego y en español. </li>
  </ol>
  
  <table class="table-auto border-collapse border border-slate-400">
    <thead>
        <tr >
          <th colspan="2" class="border border-slate-300 text-xl bg-blue-700 text-white-own text-center">Texto 1. “Acerca de la Teoría de los Humores”</th>
        </tr>
      </thead> 
    <tbody>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> 
          <span class="text-blue-700">τῶν ἔσω τοῦ </span>
          δὲ 
          <span class="text-blue-700"> φύσει ἀνθρώπου</span>
                    <span class="text-amber-800">σχῆμα τοιούτον</span>
                    <span class="text-yellow-500">κύστις</span>
                    τε καὶ
                    <span class="text-green-600">κεφαλή</span>
                    καὶ
                    <span class="text-fuchsia-500">ὑστέριαι </span>
                    <span class="text-cyan-500">γυναιξὶ</span>                   
                     καὶ
                    <span class="text-amber-400">φανερῶς </span>
                    <span class="text-red-800">ταῦτα</span>
                    <span class="text-amber-800">μάλιστα</span>
                    <span class="text-red-500">ἕλκει</span>
                    καὶ
                    <span class="text-red-800">κλήρα</span>
                    <span class="text-red-500">ἔστιν</span>
                    <span class="text-orange-500">ἔπακτοι</span>
                    <span class="text-green-700">ὑγρότητος</span>
                    <span class="text-blue-700">αἰεί.</span></td>
        <td class="border border-slate-300 text-xl text-center">
          <span class="text-blue-700">Desde dentro de la constitución del hombre</span>
                    <span class="text-amber-800">se manifiestan de tal índole</span>
                    <span class="text-yellow-500">en la vejiga,</span>
                    <span class="text-green-600">en la cabeza,</span> y 
                    <span class="text-fuchsia-500"> en el útero</span>
                    <span class="text-cyan-600">en las mujeres;</span>
                    <span class="text-red-800">estas partes</span>
                    
                    <span class="text-red-500">son las que mayormente</span>
                     <span class="text-amber-800">las que mayormente</span>
                    <span class="text-red-500">atraen</span>
                    <span class="text-blue-700">siempre</span>
                    <span class="text-green-700">siempre la humedad</span>
                    <span class="text-orange-500">desde fuera.</span></td>       
      </tr>
    </tbody>
  </table>

  <p>En el texto 1, los traductores vierten el verbo <span class="text-blue-700">εἰμί</span>   en tiempo presente 3ª persona de singular, modo indicativo: <span class="text-red-800">ἐστιν</span> = <span class="text-red-800">esν</span>, <span class="text-fuchsia-500"> lo traducen en plubarl: son.</span></p>


  <p><i>Traducción de  Bibliotheca Scriptorum Graecorum et Romanorum Mexicana</i></p>

  <p>Te invito a realizar una actividad con el texto 1 de Hipócrates “Acerca de la Teoría de los Humores”.</p>

  <ol>
    <li>Lee el texto griego en voz alta cada palabra.</li>
    <li>Cuenta las palabras, una por una en ambos textos. </li>
    <li>¿Cuál de los dos presenta más palabras?</li>
  </ol>


</section>
<?php
$content = ob_get_clean();
renderTemplatePage($menuAsignaturaPath, $content);
?>
