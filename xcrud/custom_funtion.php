<?php  

function kembali(){
    echo '<script>window.history.back();</script>';
}

function add_user_icon($value, $fieldname, $primary_key, $row, $xcrud)
{
   return '<i class="icon-user"></i>' . $value;
}

function calculate_age($value, $fieldname, $primary_key, $row, $xcrud) {
    $birthdate = new DateTime($value);
    $today = new DateTime('today');
    $age = $birthdate->diff($today)->y;
    return $age;
}
