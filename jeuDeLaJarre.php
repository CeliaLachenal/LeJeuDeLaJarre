<?php
/*
Niveau 1
Le jeu est composé de 5 jarres : 4 contiennent une clé, une contient un serpent.
Le joueur doit choisir une jarre, s’il tombe sur une clé c’est gagné, s’il tombe sur le serpent c’est perdu
 */

/* 
Niveau 2
Le joueur doit gagner 3 fois de suite au jeu pour gagner, on gérera un compteur de clés
*/



/*
Niveau 3
Demandez au joueur un niveau de difficulté :
1 : un serpent sur 5 jarres
2 : deux serpents sur 5 jarres
3 : trois serpents sur 5 jarres
*/

$jarres = ["clé", "clé", "serpent", "clé", "clé"];
shuffle($jarres);


$index = ((int)readline("Choisissez choisissez une jarre : 1, 2 , 3, 4 ou 5 \n")) - 1;
/* echo $index . "\n"; */

$counter = 0;


/* if ($jarres[$index] === "clé") {
  echo "Bravo tu à trouvé une clé ! \n";
  print_r($jarres) . "\n";
} else {
  echo "Perdu c'est une serpent ! \n";
  print_r($jarres) . "\n";
}
 */
for ($counter = 0; $counter < 4; $counter++) {
  if ($jarres[$index] === "clé") {
    $counter += 1;
    echo "Bravo tu à trouvé une clé ! \n";
    print_r($jarres) . "\n";
    echo "Nombre de clés trouvées : " . $counter . "\n";
    $index = ((int)readline("Choisissez choisissez une jarre : 1, 2 , 3, 4 ou 5 \n")) - 1;
  } else {
    echo "Perdu c'est une serpent ! \n";
    print_r($jarres) . "\n";
  }
}
