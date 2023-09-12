<?php
function is_serialized( $data, $strict = true ) {
    // If it isn't a string, it isn't serialized.
    if ( ! is_string( $data ) ) {
        return false;
    }
    $data = trim( $data );
    if ( 'N;' === $data ) {
        return true;
    }
    if ( strlen( $data ) < 4 ) {
        return false;
    }
    if ( ':' !== $data[1] ) {
        return false;
    }
    if ( $strict ) {
        $lastc = substr( $data, -1 );
        if ( ';' !== $lastc && '}' !== $lastc ) {
            return false;
        }
    } else {
        $semicolon = strpos( $data, ';' );
        $brace     = strpos( $data, '}' );
        // Either ; or } must exist.
        if ( false === $semicolon && false === $brace ) {
            return false;
        }
        // But neither must be in the first X characters.
        if ( false !== $semicolon && $semicolon < 3 ) {
            return false;
        }
        if ( false !== $brace && $brace < 4 ) {
            return false;
        }
    }
    $token = $data[0];
    switch ( $token ) {
        case 's':
            if ( $strict ) {
                if ( '"' !== substr( $data, -2, 1 ) ) {
                    return false;
                }
            } elseif ( false === strpos( $data, '"' ) ) {
                return false;
            }
            // Or else fall through.
        case 'a':
        case 'O':
            return (bool) preg_match( "/^{$token}:[0-9]+:/s", $data );
        case 'b':
        case 'i':
        case 'd':
            $end = $strict ? '$' : '';
            return (bool) preg_match( "/^{$token}:[0-9.E+-]+;$end/", $data );
    }
    return false;
}
function serialize_if_array($data){
    $inputs = array();
    foreach($data as $key=>$value){
        if(is_array($value)){
            $inputs[$key] = serialize($value);
        }else{
            $inputs[$key] = $value;
        }
    }
    return $inputs;
}
function check_if_serialize_then_unserialize($value){
  return is_serialized($value) ? unserialize($value) : $value;
}

/* function array_flatten($array) {
    if (!is_array($array)) {
      return FALSE;
    }
    $result = array();
    foreach ($array as $key => $value) {
      if (is_array($value)) {
        $result = array_merge($result, array_flatten($value));
      }
      else {
        $result[$key] = $value;
      }
    }
    return $result;
}  */

function arraySplice($array){

    foreach($array as $d){
        $d -> brand_name =  array_slice($d -> brand_name,1);
    }

    return $array;

}
function serializedTempData($serializedArray, $item)
{
    $temp = check_if_serialize_then_unserialize($serializedArray);
    for ($x = 0; $x < sizeof($temp); $x++) {
        $temp[$x] = $item;
    }

    return $temp;













    /* $a = unserialize($serializedArray);
    $a[] = $item;
    return check_if_serialize_then_unserialize($a); */
}

function formatOrderbyKey($array,$orderKey){
    $temp = array();
    foreach($orderKey as $value){
        foreach($array as $d){
            if( $value == $d->product_id){
                $temp[] = $d;
            }
        }
    }
    return $temp;
}

function FilePath($file){
    $test = [];
    foreach($file as $key => $value){
        $test[] = env('APP_URL'). $file[$key];
    }
    return $test;
}
