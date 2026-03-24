<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Torneo de Bolos</title>

<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="wrapper">

<div class="header">
    <h1>TORNEO DE BOLOS</h1>
    <p>Resultados</p>
</div>

<?php
$datos = [
"l1"=>[
"e1"=>[280,150,195,270,190],
"e2"=>[190,90,101,112,98],
"e3"=>[145,167,189,198,80]
],
"l2"=>[
"e1"=>[101,198,165,145,178],
"e2"=>[123,189,210,250,202],
"e3"=>[110,90,115,190,120]
]
];

$equipos = ["Equipo 1","Equipo 2","Equipo 3"];
$keys = ["e1","e2","e3"];

// FUNCIONES
function suma($arr){
    $s=0;
    for($i=0;$i<5;$i++){ $s+=$arr[$i]; }
    return $s;
}

function promedio($arr){
    return round(suma($arr)/5,2);
}

function mejorJugador($linea){
    $equipos=["Equipo 1","Equipo 2","Equipo 3"];
    $keys=["e1","e2","e3"];

    $max=0;$eq="";$jug=0;

    for($e=0;$e<3;$e++){
        for($j=0;$j<5;$j++){
            $p=$linea[$keys[$e]][$j];
            if($p>$max){
                $max=$p;
                $eq=$equipos[$e];
                $jug=$j+1;
            }
        }
    }
    return [$eq,$jug,$max];
}
?>

<div class="section">
<div class="section-title">Resultados</div>

<div class="grid grid-3">

<?php
// 1
echo '<div class="card">
<div class="card-label">Promedio equipo 1</div>
<div class="card-value">'.promedio($datos["l1"]["e1"]).'</div>
</div>';

// 2
echo '<div class="card">
<div class="card-label">Suma equipo 3</div>
<div class="card-value">'.suma($datos["l1"]["e3"]).'</div>
</div>';

// 3
$arr=[];$k=0;
for($i=0;$i<5;$i++){
    if($i!=3){ $arr[$k]=$datos["l1"]["e2"][$i]; $k++; }
}
$prom=round(($arr[0]+$arr[1]+$arr[2]+$arr[3])/4,2);

echo '<div class="card">
<div class="card-label">Promedio equipo 2 sin jugador 4</div>
<div class="card-value">'.$prom.'</div>
</div>';

// 4
$p=round(($datos["l1"]["e1"][1]+$datos["l1"]["e2"][1]+$datos["l1"]["e3"][1])/3,2);

echo '<div class="card">
<div class="card-label">Promedio jugadores 2</div>
<div class="card-value">'.$p.'</div>
</div>';

// 5
list($eq,$j,$p) = mejorJugador($datos["l1"]);
echo '<div class="card">
<div class="card-label">Mejor línea 1</div>
<div class="card-value">'.$eq.'</div>
<div class="card-sub">Jugador '.$j.' • '.$p.' puntos</div>
</div>';

// 6
list($eq,$j,$p) = mejorJugador($datos["l2"]);
echo '<div class="card">
<div class="card-label">Mejor línea 2</div>
<div class="card-value">'.$eq.'</div>
<div class="card-sub">Jugador '.$j.' • '.$p.' puntos</div>
</div>';

// 7
$max=0;$eq="";$jug=0;
for($e=0;$e<3;$e++){
    for($j=0;$j<5;$j++){
        $t=$datos["l1"][$keys[$e]][$j]+$datos["l2"][$keys[$e]][$j];
        if($t>$max){
            $max=$t;
            $eq=$equipos[$e];
            $jug=$j+1;
        }
    }
}
echo '<div class="card">
<div class="card-label">Ganador torneo</div>
<div class="card-value">'.$eq.'</div>
<div class="card-sub">Jugador '.$jug.' • '.$max.' puntos</div>
</div>';

// 8
$max=0;$gan="";
for($e=0;$e<3;$e++){
    $t=0;
    for($j=0;$j<5;$j++){
        $t += $datos["l1"][$keys[$e]][$j];
        $t += $datos["l2"][$keys[$e]][$j];
    }
    if($t>$max){
        $max=$t;
        $gan=$equipos[$e];
    }
}
echo '<div class="card">
<div class="card-label">Equipo ganador</div>
<div class="card-value">'.$gan.'</div>
</div>';

// 9
$min=9999;$res="";
for($e=0;$e<3;$e++){
    $t=suma($datos["l2"][$keys[$e]]);
    if($t<$min){
        $min=$t;
        $res=$equipos[$e];
    }
}
echo '<div class="card">
<div class="card-label">Menor línea 2</div>
<div class="card-value">'.$res.'</div>
</div>';

// 10
$max=0;$res="";
for($e=0;$e<3;$e++){
    $t=suma($datos["l1"][$keys[$e]]);
    if($t>$max){
        $max=$t;
        $res=$equipos[$e];
    }
}
echo '<div class="card">
<div class="card-label">Mayor línea 1</div>
<div class="card-value">'.$res.'</div>
</div>';

// 11
echo '<div class="card">
<div class="card-label">Más de 200 puntos (Línea 1)</div>
<div class="card-sub">';
for($e=0;$e<3;$e++){
    for($j=0;$j<5;$j++){
        if($datos["l1"][$keys[$e]][$j]>200){
            echo '<span class="badge badge-gold">'.$equipos[$e].' - Jugador '.($j+1).'</span> ';
        }
    }
}
echo '</div></div>';

// 12
echo '<div class="card">
<div class="card-label">Entre 100 y 150 (Línea 2)</div>
<div class="card-sub">';
for($e=0;$e<3;$e++){
    for($j=0;$j<5;$j++){
        $p=$datos["l2"][$keys[$e]][$j];
        if($p>=100 && $p<=150){
            echo '<span class="badge badge-blue">'.$equipos[$e].' - Jugador '.($j+1).'</span> ';
        }
    }
}
echo '</div></div>';

// 13
echo '<div class="card">
<div class="card-label">Orden línea 1</div>
<div class="card-sub" style="line-height:2;">';

$lista=[];$k=0;
for($e=0;$e<3;$e++){
    for($j=0;$j<5;$j++){
        $lista[$k]=[$equipos[$e],$j+1,$datos["l1"][$keys[$e]][$j]];
        $k++;
    }
}

// ordenar
for($i=0;$i<$k;$i++){
    for($j=$i+1;$j<$k;$j++){
        if($lista[$j][2]>$lista[$i][2]){
            $tmp=$lista[$i];
            $lista[$i]=$lista[$j];
            $lista[$j]=$tmp;
        }
    }
}

// mostrar
for($i=0;$i<$k;$i++){
    echo '<span class="badge badge-green">'
        .$lista[$i][0].' - Jugador '.$lista[$i][1]
        .' ('.$lista[$i][2].')</span><br>';
}

echo '</div></div>';
?>

</div>
</div>

</div>

</body>
</html>