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
  <h2>Concepto de Flexión.  Griego lengua flexiva, analítica, con poca preposición</h2>

  <p>Recuperando la experiencia del texto 1 de Hipócrates, aclaremos que <b>el griego es lengua analítica sintética flexiva</b>, y <b>el español es lengua analítica prepositiva flexiva.</b> </p>

  <p>Esto significa que aunque ambos utilizan el análisis gramatical, el griego en la terminación de la palabra cambia, flexiona para dar el significado de las palabras, si se trata de una circunstancia, usará una terminación distinta a la que usa para decir una pertenencia.</p>

  <p>El español no cambia la terminación de la palabra  para decir una circunstancia o una pertenencia, porque se sirve de las preposiciones. Por eso el griego es flexivo sintético, mientras que el español es menos flexivo y más prepositivo.</p>

  <p>El <b>griego cambia cinco veces sus terminaciones</b>, a estos cambios flexivos al final de su palabra se le llama: <b>CASO</b>. Al significado que la palabra desempeña se le llama: <b>FUNCION</b>.</p>

  <p>En la flexión de número singular y plural coinciden el griego y el español.</p>

  <p>Concepto de <b>enunciado</b>. Las palabras griegas se presentan a sí mismas en caso nominativo y caso genitivo. Para apreciar esto en conjunto veamos los cinco casos de flexión y la función o significado de cada uno. 
</p>

<p>Ejemplo de enunciado, caso, flexión y función con la palabra <span class="text-blue-800">γυνή</span>  mujer</p>
  
  <table class="table-auto border-collapse border border-slate-400">
    <thead>
        <tr >
          <th colspan="3" class="border border-slate-300 text-xl bg-blue-700 text-white-own text-center">palabra <span class="text-cyan-300">γυνή</span> mujer</th>
        </tr>
      </thead> 
    <tbody>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> enunciado</td>
        <td class="border border-slate-300 text-xl text-center"><span class="text-blue-700">γυνή, γυναικός</span></td>
        <td class="border border-slate-300 text-xl text-center"> mujer</td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> caso nominativo</td>
        <td class="border border-slate-300 text-xl text-center"><span class="text-blue-700"> γυνή (guiné)</span></td>
        <td class="border border-slate-300 text-xl text-center"> mujer</td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center">caso genitivo</td>
        <td class="border border-slate-300 text-xl text-center"><span class="text-blue-700">γυναικός (guinaikós)</span></td>
        <td class="border border-slate-300 text-xl text-center">de mujer</td>     
      </tr>
    </tbody>
  </table>

  <p>Observa que los cambios o flexiones se dan normalmente al final de la palabra griega, en español, la palabra mujer no se flexiona, sino que las preposiciones dan la situación o función según el caso griego.</p>

    <table class="table-auto border-collapse border border-slate-400">
    <thead>
        <tr >
          <th colspan="3" class="border border-slate-300 text-xl bg-blue-700 text-white-own text-center">Singular</th>
        </tr>
      </thead> 
    <tbody>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> <b>caso</b></td>
        <td class="border border-slate-300 text-xl text-center"><b>Flexión = traducción</b></td>
        <td class="border border-slate-300 text-xl text-center"> <b>Función</b></td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center">nominativo</td>
        <td class="border border-slate-300 text-xl text-center"> γυν<span class="text-blue-700">ή</span> = mujer</td>
        <td class="border border-slate-300 text-xl text-center">sujeto y predicado nominal</td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> genitivo</td>
        <td class="border border-slate-300 text-xl text-center">γυν<span class="text-blue-700">αικός</span> = de mujer</td>
        <td class="border border-slate-300 text-xl text-center">complemento determinativo</td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> dativo</td>
        <td class="border border-slate-300 text-xl text-center">γυν<span class="text-blue-700">αικί</span> = con, entre, para mujer</td>
        <td class="border border-slate-300 text-xl text-center">objeto indirecto y complementos circunstanciales de lugar, compañía, modo etc.</td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> acusativo</td>
        <td class="border border-slate-300 text-xl text-center">γυν<span class="text-blue-700">αĩκα</span> = a mujer</td>
        <td class="border border-slate-300 text-xl text-center">objeto directo</td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> vocativo</td>
        <td class="border border-slate-300 text-xl text-center">γυ<span class="text-blue-700">ναι</span> = ¡mujer!</td>
        <td class="border border-slate-300 text-xl text-center">sujeto interpelado, llamado</td>     
      </tr>
    </tbody>
  </table>

  <table class="table-auto border-collapse border border-slate-400">
    <thead>
        <tr >
          <th colspan="3" class="border border-slate-300 text-xl bg-blue-700 text-white-own text-center">Plural</th>
        </tr>
      </thead> 
    <tbody>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> <b>caso</b></td>
        <td class="border border-slate-300 text-xl text-center"><b>Flexión = traducción</b></td>
        <td class="border border-slate-300 text-xl text-center"> <b>Función</b></td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center">nominativo</td>
        <td class="border border-slate-300 text-xl text-center"> γυν<span class="text-blue-700">αĩκες</span> mujeres</td>
        <td class="border border-slate-300 text-xl text-center">sujeto, predicado nominal</td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> genitivo</td>
        <td class="border border-slate-300 text-xl text-center">γυν<span class="text-blue-700">αίκων</span> = de mujeres</td>
        <td class="border border-slate-300 text-xl text-center">complemento determinativo, posesivo</td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> dativo</td>
        <td class="border border-slate-300 text-xl text-center">γυν<span class="text-blue-700">αιξί</span> = con, por … para mujeres </td>
        <td class="border border-slate-300 text-xl text-center">complemento circunstancial, objeto indirecto</td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> acusativo</td>
        <td class="border border-slate-300 text-xl text-center">γυν<span class="text-blue-700">αĩκας</span> = a mujeres</td>
        <td class="border border-slate-300 text-xl text-center">objeto directo</td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> vocativo</td>
        <td class="border border-slate-300 text-xl text-center">γυv<span class="text-blue-700">αĩκες</span> = ¡mujeres!</td>
        <td class="border border-slate-300 text-xl text-center">sujeto interpelado, llamado</td>     
      </tr>
    </tbody>
  </table>


</section>
<?php
$content = ob_get_clean();
renderTemplatePage($menuAsignaturaPath, $content);
?>
