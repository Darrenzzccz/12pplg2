<?php

function cek_data($data){
    if(isset($_GET[$data]) == true){
    if(isset($_GET[$data]) == NULL){
        return 0;
    }else{
        return $_GET[$data];
    }
    }else{
        return 0;
    }
    }
?>
<html>
    <head>
        <title>Kalkulator</title>
    </head>
        <body>
            <form action=""method="get">
                <label>Nama</label>
                <input type="text" name="angka1"/>
                <br>
                <label>Nilai</label>
                <input type="number" name="angka2"/>
                <br>
                <input type="submit" value="tambah"/>
            </form>
       </body>
    </head>
</html>

    