<?php
$nombre = $_POST['nombre'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EduSmart - Panel</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f4f6f9;
        }

        h1 {
            text-align: center;
        }

        .menu {
            text-align: center;
            margin: 20px;
        }

        .menu button {
            margin: 5px;
            padding: 10px;
            cursor: pointer;
        }

        .seccion {
            display: none;
            padding: 20px;
            background: white;
            margin: 20px;
            border-radius: 10px;
        }

        .activa {
            display: block;
        }
    </style>

    <script>
        function mostrar(seccion) {
            let secciones = document.getElementsByClassName("seccion");
            for (let i = 0; i < secciones.length; i++) {
                secciones[i].classList.remove("activa");
            }
            document.getElementById(seccion).classList.add("activa");
        }
    </script>

</head>
<body>

<h1>Hola <?php echo $nombre; ?> 👋</h1>
<h2 style="text-align:center;">Panel EduSmart</h2>

<div class="menu">
    <button onclick="mostrar('videos')">📹 Videos</button>
    <button onclick="mostrar('quizzes')">📝 Quizzes</button>
    <button onclick="mostrar('tareas')">📅 Tareas</button>
    <button onclick="mostrar('progreso')">📊 Progreso</button>
</div>

<!-- 📹 VIDEOS -->
<div id="videos" class="seccion activa">
    <h3>Videos Educativos</h3>
    
    <p>Aquí puedes ver videos para aprender:</p>

    <iframe width="300" height="200" 
    src="https://www.youtube.com/embed/ecsTOP8A1BU"
    src="https://www.youtube.com/embed/poOy-DOl_yk"
    frameborder="0" allowfullscreen></iframe>

     <iframe width="300" height="200" 
    src="https://www.youtube.com/embed/poOy-DOl_yk"
    frameborder="0" allowfullscreen></iframe>

    <p>(Puedes cambiar VIDEO_ID por cualquier video de YouTube)</p>
</div>

<!-- 📝 QUIZZES -->
<div id="quizzes" class="seccion">
    <h3>Realizar Quizzes</h3>

    <form id="quizForm">

        <p>1. ¿Cuánto es 5 + 3?</p>
        <input type="radio" name="q1" value="0"> 6<br>
        <input type="radio" name="q1" value="1"> 8<br>
        <input type="radio" name="q1" value="0"> 10<br>

        <p>2. ¿Capital de El Salvador?</p>
        <input type="radio" name="q2" value="1"> San Salvador<br>
        <input type="radio" name="q2" value="0"> Santa Ana<br>
        <input type="radio" name="q2" value="0"> La Unión<br>

        <p>3. ¿Resultado de 10 - 4?</p>
        <input type="radio" name="q3" value="1"> 6<br>
        <input type="radio" name="q3" value="0"> 5<br>
        <input type="radio" name="q3" value="0"> 7<br>

        <p>4. ¿Lenguaje de programación web?</p>
        <input type="radio" name="q4" value="1"> HTML<br>
        <input type="radio" name="q4" value="0"> Excel<br>
        <input type="radio" name="q4" value="0"> Word<br>

        <p>5. ¿Cuánto es 7 x 2?</p>
        <input type="radio" name="q5" value="1"> 14<br>
        <input type="radio" name="q5" value="0"> 12<br>
        <input type="radio" name="q5" value="0"> 16<br>

        <p>6. ¿Planeta rojo?</p>
        <input type="radio" name="q6" value="1"> Marte<br>
        <input type="radio" name="q6" value="0"> Tierra<br>
        <input type="radio" name="q6" value="0"> Venus<br>

        <p>7. ¿Resultado de 9 ÷ 3?</p>
        <input type="radio" name="q7" value="1"> 3<br>
        <input type="radio" name="q7" value="0"> 2<br>
        <input type="radio" name="q7" value="0"> 4<br>

        <p>8. ¿Qué significa CPU?</p>
        <input type="radio" name="q8" value="1"> Unidad Central de Procesamiento<br>
        <input type="radio" name="q8" value="0"> Control Personal Único<br>
        <input type="radio" name="q8" value="0"> Sistema Principal<br>

        <p>9. ¿Cuánto es 6²?</p>
        <input type="radio" name="q9" value="1"> 36<br>
        <input type="radio" name="q9" value="0"> 12<br>
        <input type="radio" name="q9" value="0"> 30<br>

        <p>10. ¿Idioma usado en la web?</p>
        <input type="radio" name="q10" value="1"> HTML<br>
        <input type="radio" name="q10" value="0"> Paint<br>
        <input type="radio" name="q10" value="0"> Windows<br>

        <br><br>
        <button type="button" onclick="calcular()">Ver resultado</button>
    </form>

    <h4 id="resultado"></h4>

   <script>
function calcular() {
    let total = 0;
    let form = document.forms["quizForm"];

    for (let i = 1; i <= 10; i++) {
        let respuesta = form["q" + i];
        for (let j = 0; j < respuesta.length; j++) {
            if (respuesta[j].checked) {
                total += parseInt(respuesta[j].value);
            }
        }
    }

    document.getElementById("resultado").innerHTML =
        "Tu puntaje es: " + total + " / 10 🎯";

    let porcentaje = total * 10;

    document.getElementById("barra").value = porcentaje;

    document.getElementById("textoProgreso").innerHTML =
        "Progreso general: " + porcentaje + "%";
}
</script>
</div>
<!-- 📅 TAREAS -->
<div id="tareas" class="seccion">
    <h3>Tareas</h3>

    <ul>
        <li>📌 Matemática: página 20</li>
        <li>📌 Lenguaje: resumen</li>
        <li>📌 Ciencias: investigación</li>
    </ul>
</div>

<!-- 📊 PROGRESO -->
<div id="progreso" class="seccion">
    <h3>Progreso</h3>

    <p id="textoProgreso">Progreso general: 0%</p>

    <progress id="barra" value="0" max="100"></progress>
</div>

</body>
</html>