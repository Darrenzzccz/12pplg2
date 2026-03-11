<?php
function db(){
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "XII_PPLG2"
    );
    if ($koneksi->conne_errno == 1){
        return $koneksi->connect_error;
    }else{
        return $koneksi;
    }
}
function tampil () {
    $query = "SELECT * FROM sayur";
    $data = mysqli_query(db(),$query);
    return $data;
}

?>