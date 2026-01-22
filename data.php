<?php 

    include('db.php');

    $dokumens  = [];
    $kasuss    = [];
    $kendaraan = [];
    $materials = [];

    /* dokumens */
    $res = $conn->query("SELECT * FROM dokumens");
    while ($row = $res->fetch_object()) {
        $dokumens[] = $row;
    }

    /* kasuses */
    $res = $conn->query("SELECT * FROM kasuses");
    while ($row = $res->fetch_object()) {
        $kasuss[] = $row;
    }

    /* jenis kendaraan */
    $res = $conn->query("SELECT * FROM jenis_kendaraans");
    while ($row = $res->fetch_object()) {
        $kendaraans[] = $row;
    }

    /* materials */
    $res = $conn->query("SELECT * FROM materials");
    while ($row = $res->fetch_object()) {
        $materials[] = $row;
    }


    $kronologi_default = $kasuss[0]->kronologi ?? '';

?>