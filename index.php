<?php 

//Variables.
$name = "Santiago";
$isVan = true;
$age = '44';

//Se concatena con el punto .
$newAgeConcatenada = $newAge."Holis";

//Las constantes no funcionan en tiempo de ejecucion . Por ende no pueden estar
//dentro de bucles , son mas bien estaticas.

//Constante GLOBAL (Para todos los ficheros)
define('LOGO_URL', 'https://img');

//Constante solo en este fichero (A no ser que se relacione como objeto).
const NOMBRE = "San";

//Si queres repetir la constante con el mismo nombre asi sea en otro fichero
//te va a tirar error (no crashea pero lo muestra renderizado).
//define('LOGO_URL', 'https://img22222222');

//Devuelve true.
$isOld = $age > 40;

// !$isVan && $age > 40;

//Condicionales
if($isOld){
    echo "<h2>Estas viejo $name</h2>";
//Siempre elseif junto.
} elseif ($isVan){
    echo "isVan es true, entonces me muestra esto";
}else{
    echo "si isVan fuera false, entonces me mostraria esto";
}

//Otro tipo de comparador logigo . Si es true entra por el ? , si es false :
$outputAge = $isOld
    ? 'Sos viejo'
    : 'Sos joven';

$newAge = $age + 1; // = 45 (se suma , no se concatena. Intenta resolver cambiando
                            //el tipo de dato).

//Muestra el tipo de dato de la variable , su valor y la ruta de el .php.
var_dump($name);
var_dump($isVan);
var_dump($age);

//Muestra solo el tipo de dato.
gettype($age);

//Muestra true o false segun la pregunta.
is_int($age);

//La barra invertida nos permite poner comillas o $ en el texto.
$output = "Hola \$$name, con $age años ";

//Sentencia Match (mejor que switch) se puede asignar directamente a la variable
//y el resultado ser almacenado ahí. Recibiendo un parametro para matchear con el caso
//o pasandole true como parametro y poner condiciones como en el ejemplo 2

//ej 1
$outputAge = match($age){
    0,1,2, => "Sos un bebé $name",
    3,4,5,6 => "Sos un nene $name",
    7,8,9,10,11,12 => "Sos un pibito $name",
    13,14,15,16,17,18 => "Sos un adolecente $name",
    19,20,21,22,23,24,25 => "Sos un adulto joven $name",
    default => "Sos un adulto $name"
};

//ej 2
$outputAgeDos = match(true){
    $age < 2 => "Sos un bebé $name",
    $age < 6 => "Sos un nene $name",
    $age < 12 => "Sos un pibito $name",
    $age < 18 => "Sos un adolecente $name",
    $age < 25 => "Sos un adulto joven $name",
    default => "Sos un adulto $name"
};

//Arrays (Listas) se pueden mezclar datos
$besLanguages = ["Php", "MYSQL", "Phyton",1,2,3];

//Aca va a agregar el elemento en el indice indicado entre los corchetes
$besLanguages[3] = "Java";

//De esta manera lo agrega a lo ultimo del array
$besLanguages[] = "JavaScript";
?>



<!-- Los bucles se manejan de esta manera , $bestLanguages es el array y
$language es como lo vamos a llamar dentro del bucle para renderizar -->
<ul>
    <?php foreach ($bestLanguajes as $language) : ?>
        <li>*<?=$language?></li>
    <?php endforeach;?>
</ul>

<!-- Para mostrar los indices de cada dato se usa $key =>
    <?php foreach ($bestLanguajes as $key => $language) : ?>
        <li><?=$key. " " .$language?></li>
    <?php endforeach;?> -->



<!-- Arrays asociativos (Diccionarios en python , key => value) simulan ser objetos -->
    <?php 
        $person = [
            "name" => "Santiago",
            "age" => 28,
            "isvan" => true,
            // Pueden conter listas
            "languages" => ["PHP","Java","JavaScript","MYSQL"]
        ];
    
    ?>



<h1>
    <?= $newAge; 
        $newAgeConcatenada;
        $output;
    ?>
    
</h1>

<h1> 
    <!-- Hace echo del indice 3 del array -->
    El mejor lenguaje es <?= $bestLanguages[3] ?>
</h1>

<!-- Conectarse con una api -->

<?php 

const API_URL = 'https://pokeapi.co/api/v2/pokemon';

#Inicializar una nueva sesion de cURL; ch= cURL handle
$ch = curl_init(API_URL);

//Indicar que queremos recibir el resultado de la peticion y no mostrarla en pantalla
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);

//Ejecutar la peticion y guardamos el resultado
$result = curl_exec($ch);

//Recibimos los datos y decodificamos el JSON y true para que nos lo ponga en un array asociativo
$data = json_decode($result,true);

//si solamente queres hacer un get de una api lo hacemos con file_get_contents , ya decodifica el json
//$result = file_get_contents(API_URL);

//Cerramos la conexion de curl
curl_close($ch);



//Mostramos lo que nos trae
var_dump($data);
?>
