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
  <h2>Morfología: verbos, concepto de enunciado en verbos</h2>

  <h3>Texto 2.</h3>

  <p>En el siguiente Texto original1 veremos cómo se presentan los verbos griegos en ω omega. Son verbos transitivos, llevan un  objeto directo que puede ser un sustantivo o un adjetivo, este se presenta en caso acusativo, verás los casos y declinación en las siguientes pantallas. Recuerda <b>la conjugación verbal</b>: el verbo se conjuga o flexiona en cuatro ángulos: </p>

 <table class="table-auto border-collapse border border-slate-400">
    <tbody>
      <tr>
        <td class="border border-slate-300 text-xl text-center text-cyan-400">Persona</td>
        <td class="border border-slate-300 text-xl text-center">Hay tres personas gramaticales: 1ª la que habla, 2ª a quien se habla, 3ª de quien se habla.</td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center text-green-700">Número</td>
        <td class="border border-slate-300 text-xl text-center">Hay dos números: singular y plural. Existe la 1ª, 2ª y 3ª  persona de singular,  y  1ª , 2ª, 3ª persona de plural. </td>    
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center text-fuchsia-700">Tiempo</td>
        <td class="border border-slate-300 text-xl text-center">Básicamente, la forma de hablar se expresa en pretérito, presente o futuro.</td>    
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center text-purple-500">Modo</td>
        <td class="border border-slate-300 text-xl text-center">
          <p>Hay tres modos básicos de expresión: </p>
          <ol>
            <li><span class="text-blue-500">Modo Indicativo.</span> Es el modo real de hablar, indica, afirma o niega algo en la realidad. Ejemplo: <span class="text-blue-500">los dioses modelan a Pandora.</span></li>
            <li><span class="text-green-500">Modo Subjuntivo.</span>Es el modo irreal de hablar, expresa deseo o posibilidad. Ejemplo: <span class="text-green-500">que los dioses modelen a pandora.</span></li>
            <li><span class="text-orange-500">Modo Imperativo.</span> Es el modo de la orden, o del mandato. Ejemplo: <span class="text-orange-500">Dioses, modelad / modelen a Pandora.</span></li>
          </ol>
        </td>   
      </tr>
    </tbody>
  </table>

  <p><span class="text-blue-500">Πλάσσουσιν</span> plassousin es tercera persona de plural tiempo presente modo indicativo del verbo <span class="text-blue-500">πλάσσω / πλάττω</span> = modelan, plasman. </p>
  <p>
    <span class="text-blue-500">ἀφανίζειν</span> afanítzein es un infinitivo presente activo del verbo <span class="text-blue-500">ἀφανίζω</span> = desaparecer. 
  </p>

  <p>
    <span class="text-blue-500">θέλει</span>  thélei es tercera persona de tiempo presente modo indicativo del verbo <span class="text-blue-500">θέλω</span> = quiere.
  </p>

    <p>Te presento a continuación un ejemplo de conjugación verbal en español para que visualices las personas gramaticales. Conjugamos el verbo <b>entrar</b>. A este ejercicio también se le llama análisis gramatical de verbos.
    </p>

    <table class="table-auto border-collapse border border-slate-400">
    <tbody>

    <tr >
          <td colspan="2" class="border border-slate-300 text-xl bg-blue-700 text-white-own text-center">Tiempo  presente Modo  indicativo</td>
          <td rowspan="2" class="border border-slate-300 text-xl text-center">Analizamos el verbo de manera abreviada así:</td>
        </tr>

      <tr>
        <td class="border border-slate-300 text-xl text-center"> <b>Singular</b></td>
        <td class="border border-slate-300 text-xl text-center"> <b>Singular</b></td>   
      </tr>

      <tr>
        <td class="border border-slate-300 text-xl text-center">
          <p><span class="text-purple-500">1a</span> yo entro.</p> 
          <p><span class="text-purple-500">2a</span> tú entras.</p>
          <p><span class="text-purple-500">3a</span> él entra</p>

        </td>
        <td class="border border-slate-300 text-xl text-center">
          <p><span class="text-blue-500">1a</span> yo entro.</p> 
          <p><span class="text-blue-500">2a</span> tú entras.</p>
          <p><span class="text-blue-500">3a</span> él entra</p>
        </td>

        <td class="border border-slate-300 text-xl text-center">
          <p><span class="text-purple-500">1a</span> .p. s. pres. ind. = entro.
</p> 
          <p><span class="text-purple-500">2a</span>p. s. pres. ind. = entras..</p>
          <p><span class="text-purple-500">3a</span> p.s. pres. ind. = entra.
</p>
        </td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> <b>Plural</b></td>
        <td class="border border-slate-300 text-xl text-center"><b>Plural</b></td>
        <td class="border border-slate-300 text-xl text-center"></td>     
      </tr>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> 
           <p><span class="text-purple-500">1a</span>nosotros entramos</p> 
          <p><span class="text-purple-500">2a</span> vosotros/ustedes entrais/entran.</p>
          <p><span class="text-purple-500">3a</span> ellos entran</p>
        </td>

        <td class="border border-slate-300 text-xl text-center">
          <p><span class="text-blue-500">1a</span>  entramos</p> 
          <p><span class="text-blue-500">2a</span>  entrais/entran. </p>
          <p><span class="text-blue-500">3a</span> entran.</p>
        </td>

        <td class="border border-slate-300 text-xl text-center">
          <p><span class="text-purple-500">1a</span> p.pl.pres. ind. =entramos.
</p> 
          <p><span class="text-purple-500">2a</span>entrais/entran.</p>
          <p><span class="text-purple-500">3a</span>  p. pl. pres. ind .=entran..</p>
        </td>     
      </tr>
    </tbody>
  </table>

    <p>
        En la siguiente tabla, te invito a revisar la conjugación verbal, observa la raíz del verbo que permanece sin cambios y al final de las palabras es donde ocurre la desinencia o flexión, esta flexión verbal se llama conjugación.
    </p>

    <table class="table-auto border-collapse border border-slate-400">
    <thead>
        <tr >
          <th colspan="5" class="border border-slate-300 text-xl bg-blue-700 text-center"> <p class="text-white">CONJUGACIÓN VERBAL. </p>
          <p class="text-white">Conjugación en tiempo presente modo indicativo de estos cinco verbos en ω voz activa transitiva.</p>
          </th>
        </tr>
    <tbody>
      <tr>
        <td class="border border-slate-300 text-xl text-center text-amber-500"> <b>ἀφανίζω</b></td>
        <td class="border border-slate-300 text-xl text-center text-blue-500"> <b>γαμέω /γαμῶ</b></td>
        <td class="border border-slate-300 text-xl text-center text-purple-500"> <b>εἰσβαίνω</b></td>
        <td class="border border-slate-300 text-xl text-center text-pink-500"> <b>θέλω</b></td>
        <td class="border border-slate-300 text-xl text-center text-green-500"> <b>πλάσσω /πλάττω</b></td>          
      </tr>

      <tr>
        <td class="border border-slate-300 text-xl text-center"> <b>Singular</b></td>
        <td class="border border-slate-300 text-xl text-center"> <b>Singular</b></td>
        <td class="border border-slate-300 text-xl text-center"> <b>Singular</b></td>
        <td class="border border-slate-300 text-xl text-center"> <b>Singular</b></td>
        <td class="border border-slate-300 text-xl text-center"> <b>Singular</b></td>
      </tr>
      <tr>
         <td class="border border-slate-300 text-xl text-center"> 
            <p>1ra <span class="text-amber-500">ἀφανίζω</span>= yo destruyo</p> 
          <p>2a <span class="text-amber-500">ἀφανίζεις</span>= tu destruyes</p>
          <p>3a <span class="text-amber-500">ἀφανίζει</span>= ellos destruyen</p>
        </td>
        <td class="border border-slate-300 text-xl text-center"> 
            <p>1ra <span class="text-blue-500"> γαμῶ </span>= yo tomo esposa.</p> 
          <p>2a <span class="text-blue-500"> γαμεῖs</span>= tú tomas esposa.</p>
          <p>3a <span class="text-blue-500">γαμεῖ</span>= él toma esposa.</p>
        </td>
        <td class="border border-slate-300 text-xl text-center"> 
            <p>1ra <span class="text-purple-500"> εἰσβαίνω </span>= yo entro.</p> 
          <p>2a <span class="text-purple-500">εἰσβαίνει</span>= tú entras</p>
          <p>3a <span class="text-purple-500">εἰσβαίνει</span>= él entra.</p>
        </td>
        <td class="border border-slate-300 text-xl text-center"> 
            <p>1ra <span class="text-pink-500"> Θέλω </span>= yo quiero.</p> 
          <p>2a <span class="text-pink-500">θέλεις </span>= tú quieres</p>
          <p>3a <span class="text-pink-500">θέλει</span>= él quiere.</p>
        </td>
        <td class="border border-slate-300 text-xl text-center"> 
            <p>1ra <span class="text-green-500"> πλαάσσω </span>= yo plasmo.</p> 
          <p>2a <span class="text-green-500">πλάσσες </span>= tú plasmas.</p>
          <p>3a <span class="text-green-500">πλάσσει</span>= él plasma.</p>
        </td> 
      </tr>
      <tr>
         <td class="border border-slate-300 text-xl text-center"> <b>Plural</b></td>
        <td class="border border-slate-300 text-xl text-center"> <b>Plural</b></td>
        <td class="border border-slate-300 text-xl text-center"> <b>Plural</b></td>
        <td class="border border-slate-300 text-xl text-center"> <b>Plural</b></td>
        <td class="border border-slate-300 text-xl text-center"> <b>Plural</b></td>
      </tr>
      <tr>
         <td class="border border-slate-300 text-xl text-center"> 
            <p>1ra <span class="text-amber-500">ἀφανίζομεν</span>= nos destruimos</p> 
          <p>2a <span class="text-amber-500">.ἀφανίζετε</span>= tu destruyes</p>
          <p>3a <span class="text-amber-500">.ἀφανίζουσι</span>= ellos destruyen</p>
        </td>
        <td class="border border-slate-300 text-xl text-center"> 
            <p>1ra <span class="text-blue-500"> γαμοῦμεν </span>= nos tomamos esposa.</p> 
          <p>2a <span class="text-blue-500"> γαμεῖτε</span>= t vos tomais esposa / ust. toman esposa.</p>
          <p>3a <span class="text-blue-500">γαμούσουσι </span>= ellos toman esposa.</p>
        </td>
        <td class="border border-slate-300 text-xl text-center"> 
            <p>1ra <span class="text-purple-500"> εἰσβαίνομεν </span>= nos entramos.</p> 
          <p>2a <span class="text-purple-500">εἰσβαίνετε</span>= vos entráis/ ustedes entran.</p>
          <p>3a <span class="text-purple-500">εἰσβαίνουσι</span>= ellos entran.</p>
        </td>
        <td class="border border-slate-300 text-xl text-center"> 
            <p>1ra <span class="text-pink-500">θέλομεν </span>= nos queremos.</p> 
          <p>2a <span class="text-pink-500">θέλετε </span>= tú quieres/ ustedes quieren.</p>
          <p>3a <span class="text-pink-500">θέλουσι </span>= ellos quieren.</p>
        </td>
        <td class="border border-slate-300 text-xl text-center"> 
            <p>1ra <span class="text-green-500"> πλάσσομεν </span>= nos plasmamos.</p> 
          <p>2a <span class="text-green-500">πλάσσετε</span>= vos. Plasmais / ust. plasman.</p>
          <p>3a <span class="text-green-500">πλάσσουσι</span>= ellos plasman.</p>
        </td> 
      </tr>
       
    </tbody>
  </table>

  <p>Ahora que terminaste de leer la conjugación verbal te invito a leer este texto griego para que veas algunos de estos verbos escritos en su contexto griego.</p>

  <p>Texto dos. <b>APOLODORO</b>,<i> Bibliotheca Mitológica I</i>, 7,2 <span class="text-blue-500"> Δευκαλίων καì Πύρρα καì ὁ Κατακλυσμός </span> </p>

  <table class="table-auto border-collapse border border-slate-400"> 
    <tbody>
      <tr>
        <td class="border border-slate-300 text-xl text-center"> <span class="text-blue-500">Προμηθέος</span>
                δὲ
                <span class="text-blue-500">Παῖς</span>
                <span class="text-purple-500">Δευκαλίων</span>
                <span class="text-[#FF0000]">ἐγένετο.</span>
                <span class="text-purple-500">οὗτος</span>
                <span class="text-blue-500">βασιλεύων</span>
                <span class="text-blue-500">τῶν</span>
                Περὶ
                <span class="text-[#20B05A]">τὴν Φθίαν τόπων</span>

                <span class="text-blue-500">υἱώδη</span>
                οἱ

                <span class="text-[#FF0000]">γαμεῖ</span>
                <span class="text-[#20B05A]">Πύρραν τὴν</span>
                <span class="text-blue-500">Ἐπιμηθέως</span>
                καὶ
                <span class="text-blue-500">Πανδώρας,</span>
                <span class="text-[#20B05A]">τὴν</span>

                <span class="text-[#FF0000]">πλάσσουσιν</span>
                <span class="text-purple-500">θεοὶ</span>
                <span class="text-green-500">Πρώτην γυναῖκα.</span>
                ἐπεὶ δὲ
                <span class="text-red-500">ἀφάνιζε</span>
                <span class="text-purple-500">Ζεὺς</span>

                <span class="text-[#20B05A]">τὸ Ὀλύμπιον</span>
                <span class="text-red-500">θέλει</span>
                <span class="text-green-500">γενος</span>
                <span class="text-blue-500">ὑποθέλου</span>
                <span class="text-blue-500">Προμηθέος</span>
                <span class="text-purple-500">Δευκαλίων</span>
                <span class="text-amber-500">τεκταινάμενος</span>
                <span class="text-green-500">λάρνακα,</span>
                <span class="text-amber-500">ἐνθέμενος</span>
                καὶ
                <span class="text-green-500">τὰ</span>
                <span class="text-green-500">ἐπιτήδεια</span>
                εἰς
                <span class="text-green-500"> ταύτην</span>
                μετὰ καὶ
                <span class="text-blue-500">Πύρρας</span>
                <span class="text-red-500">εἰσβαίνει.</span>
              </td>

        <td class="border border-slate-300 text-xl text-center"> 
                <span class="text-blue-500">De Prometeo</span>
    y
    <span class="text-blue-500">hijo</span>
    <span class="text-purple-500">Deucalión</span>
    <span class="text-[#FF0000]">nació.</span>
    <span class="text-purple-500">Este</span>
    <span class="text-blue-500">reinaba</span>
    <span class="text-blue-500">en los</span>
    lugares
    <span class="text-[#20B05A]">en torno a Ftía.</span>

    <span class="text-blue-500">noble</span>
    allí

    <span class="text-[#FF0000]">toma por esposa</span>
    <span class="text-[#20B05A]">a Pirra, la</span>
    <span class="text-blue-500">hija de Epimeteo</span>
    y
    <span class="text-blue-500">Pandora,</span>
    <span class="text-[#20B05A]">la</span>

    <span class="text-[#FF0000]">modelan</span>
    <span class="text-purple-500">los dioses</span>
    <span class="text-green-500">como primera mujer.</span>
    Después
    <span class="text-red-500">destruía</span>
    <span class="text-purple-500">Zeus</span>

    <span class="text-[#20B05A]">el género olímpico</span>
    <span class="text-red-500">quiere</span>
    <span class="text-green-500">género</span>
    <span class="text-blue-500">de los que están debajo</span>
    <span class="text-blue-500">de Prometeo</span>
    <span class="text-purple-500">Deucalión</span>
    <span class="text-amber-500">habiendo construido</span>
    <span class="text-green-500">un arca,</span>
    <span class="text-amber-500">habiendo introducido</span>
    y
    <span class="text-green-500">las</span>
    <span class="text-green-500">cosas necesarias</span>
    dentro de
    <span class="text-green-500">ella</span>
    junto también con
    <span class="text-blue-500">Pirra</span>
    <span class="text-red-500">entra.</span></td>    
      </tr>
      <tr>
        <td colspan="2" class="border border-slate-300 text-xl"> <p>En el texto coloreo los verbos de rojo para resaltarlos.</p>

    <p>Aparece la forma conjugada en el texto, y así la traduzco.</p>

    <p>En la tabla Enunciado del Verbo griego en
    <span class="font-bold">ω</span>
    las siguientes formas corresponden siempre a como se presenta el verbo griego:
    en 1ª persona singular de tiempo presente de Modo Indicativo.</p>

    <p>Ejemplo:
    <span class="text-blue-500">γαμεῖ</span>
    gamei, es tercera persona de singular, tiempo presente de modo indicativo del verbo
    <span class="text-blue-500 font-bold">γαμέω</span>
    /
    <span class="text-blue-500 font-bold">γαμῶ</span>
    = toma por esposa.</p></td>    
      </tr>
      
    </tbody>
  </table>


  


 
 

 

</section>
<?php
$content = ob_get_clean();
renderTemplatePage($menuAsignaturaPath, $content);
?>
