<?php
function format_price($number, $suffix = 'đ'){
    return number_format($number) . $suffix;
}
?>