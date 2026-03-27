<?php
for($i=500; $i<2000; $i++){ 
    $u = posix_getpwuid($i);
    if ($u) {
        echo "ID: $i - Kullanıcı: " . $u['name'] . " - Ev Dizini: " . $u['dir'] . "<br>";
    }
}
?>
