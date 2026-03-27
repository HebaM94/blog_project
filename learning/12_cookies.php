<?php

setcookie('name', 'Heba', time() + 86400); // expires in 1 day
setcookie('age', '30', time() + 86400); // expires in 1 day

if (isset($_COOKIE['name'])) {
    echo $_COOKIE['name'];
}

setcookie('name', '', time() - 86400); // delete cookie