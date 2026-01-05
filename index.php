<?php

// array et boocle
$number=[1,3,4,5];

// $_SERVER['USERS'] ='YOUNES';
// var_dump($_SERVER);
foreach($number as $valeu){
    echo "$valeu \n";
}


$name=["ghizlane","ikram","ltifa"];

foreach($name as $names){
    echo "Bonjour $names \n";
}

$pares =[1,2,3,4,5,6];

foreach($pares as $par){
    if($par%2==0){
        echo $par. " ";
    }
}

$somme =[1,2,3,4,5,6];
$s=0;
foreach($somme as $som){
    $s =$s+ $som;
   
}
 echo "\n $s";

echo "\n";
$user =["name" =>"ghizlane", "age"=>"23"];
foreach($user as $key => $valeu){
    echo "$key : $valeu \n";
}


$max =[1,5,7,2,8,0];

$M =0;
foreach($max as $maximon){
    if($M <=$maximon ){
       $M=$maximon ;
      
    }
}

  echo "$M";


$age =[
["name"=>"ikram","age"=>12],
["name"=>"ismail","age"=>25],
["name"=>"islam","age"=>22],
["name"=>"ikram","age"=>16]
];
echo "\n";
foreach($age as $ages){
    if($ages["age"]>=18){
        echo $ages["name"] .":".$ages["age"] ."\n";
    }
}


//les function
echo "les function \n";
function number($a){
    return $a;
}

echo number(5)."\n";

function summes($s,$b){
    
return $s + $b;
}

echo summes(2,2)."\n";

function string($stringe){
    return $stringe;
}

echo string("Bonjour")."\n";

function somme($sum=[]){
    $s =0;
 foreach($sum as $ss){
    $s +=$ss;
 }

 return $s;
}

echo somme([1,1,2,3,4])."\n";

function paire($pair=[]){
    
    foreach($pair=[] as $pa){
        if($pa%2==0){
            echo $pa; 
        }
    }

    return ;
}

echo paire($pair=[1,2,3,4,5,6])."\n";
 session_start();

 $_SESSION['user'] = "ghizlane";









