<?php
function printData($data, $die = true){
    
    
    if(is_object($data) || is_array($data)){
        print_r($data);
    } else {
        echo $data;
    }
    if($die){
        echo '<br>FIM</br>';
    }
}