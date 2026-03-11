<?php

function angka1(){
    echo 17; //
}
function angka2(){
    return 17;
}

$umur= 17;
if (angka1() >= 17){
    echo "Dapat KTP";
}else{
    echo "Ga Dapat KTP";
}
?>