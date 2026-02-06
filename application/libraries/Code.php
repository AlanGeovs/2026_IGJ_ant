<?php
  defined('BASEPATH') OR exit('No direct script access allowed');
  class Code extends CI_Controller {
    function __construct() {
      // $this -> ci = & get_instance();
    }
    // --------------- generador de codigo --------------- //
    public function __index($library_code = NULL){
      // TRUE O FALSE EN LA OPCIÓN QUE QUIERAS AÑADIR
      $opc_letras = TRUE; //  FALSE para quitar las letras
      $opc_numeros = TRUE; // FALSE para quitar los números
      $opc_letrasMayus = TRUE; // FALSE para quitar las letras mayúsculas
      $opc_especiales = FALSE; // FALSE para quitar los caracteres especiales
      $longitud = $library_code;
      $password = "";
      $letras ="abcdefghijklmnopqrstuvwxyz";
      $numeros = "1234567890";
      $letrasMayus = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
      $especiales ="|@#~$%()=^*+[]{}-_";
      $listado = "";
      if ($opc_letras == TRUE) {
        $listado .= $letras;
      }
      if ($opc_numeros == TRUE) {
        $listado .= $numeros;
      }
      if($opc_letrasMayus == TRUE) {
        $listado .= $letrasMayus;
      }
      if($opc_especiales == TRUE) {
        $listado .= $especiales;
      }
      str_shuffle($listado);
      $max = strlen($listado)-1;
      for( $i=1; $i<=$longitud; $i++) {
        $password[$i] = $listado[mt_rand(0,$max)];
        str_shuffle($listado);
      }
      return $password;
    }
    // --------------- generador de codigo --------------- //
    public function __number($library_code = NULL){
      // TRUE O FALSE EN LA OPCIÓN QUE QUIERAS AÑADIR
      $opc_letras = FALSE; //  FALSE para quitar las letras
      $opc_numeros = TRUE; // FALSE para quitar los números
      $opc_letrasMayus = FALSE; // FALSE para quitar las letras mayúsculas
      $opc_especiales = FALSE; // FALSE para quitar los caracteres especiales
      $longitud = $library_code;
      $password = "";
      $letras ="abcdefghijklmnopqrstuvwxyz";
      $numeros = "1234567890";
      $letrasMayus = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
      $especiales ="|@#~$%()=^*+[]{}-_";
      $listado = "";
      if ($opc_letras == TRUE) {
        $listado .= $letras;
      }
      if ($opc_numeros == TRUE) {
        $listado .= $numeros;
      }
      if($opc_letrasMayus == TRUE) {
        $listado .= $letrasMayus;
      }
      if($opc_especiales == TRUE) {
        $listado .= $especiales;
      }
      str_shuffle($listado);
      $max = strlen($listado)-1;
      for( $i=1; $i<=$longitud; $i++) {
        $password[$i] = $listado[mt_rand(0,$max)];
        str_shuffle($listado);
      }
      return $password;
    }
    //--------------- FUNCIÓN PARA REEMPLAZAR UN CARACTER ---------------//
    public function __replace($cadena)
    {
      $cadena = mb_convert_encoding($cadena, 'UTF-8', mb_list_encodings());
      $cadena = trim($cadena);
      $query_caracteres = array('Á','À','Â','Ä','á','à','ä','â','ª','É','È','Ê','Ë','é','è','ë','ê','Í','Ì','Ï','Î','í','ì','ï','î','Ó','Ò','Ö','Ô','ó','ò','ö','ô','Ú','Ù','Û','Ü','ú','ù','ü','û','Ñ','ñ','Ç','ç');
      $query_replace =    array('a','a','a','a','a','a','a','a','a','e','e','e','e','e','e','e','e','i','i','i','i','i','i','i','i','o','o','o','o','o','o','o','o','u','u','u','u','u','u','u','u','n','n','c','c');
      $cadena = str_replace($query_caracteres, $query_replace, $cadena);
      return $cadena;
    }
    //--------------- FUNCIÓN PARA REEMPLAZAR UN CARACTER ---------------//
    public function __replace_space($cadena)
    {
      $cadena = mb_convert_encoding($cadena, 'UTF-8', mb_list_encodings());
      $cadena = trim($cadena);
      $query_caracteres = array(' ',':',';','.','?','¿','!','¡','%','$','#','&','(',')','=','+','@');
      $query_replace =    array('_','_','_','_','_','_','_','_','_','_','_','_','_','_','_','_','_');
      $cadena = str_replace($query_caracteres, $query_replace, $cadena);
      return $cadena;
    }
    //--------------- FUNCIÓN PARA REEMPLAZAR UN CARACTER ---------------//
    public function __replace_mayus($cadena)
    {
      $cadena = mb_convert_encoding($cadena, 'UTF-8', mb_list_encodings());
      $cadena = trim($cadena);
      $query_caracteres = array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','Ñ','O','P','Q','R','S','T','U','V','W','X','Y','Z');
      $query_replace =    array('a','b','c','d','e','f','g','h','i','j','k','l','m','n','_','o','p','q','r','s','t','u','v','w','x','y','z');
      $cadena = str_replace($query_caracteres, $query_replace, $cadena);
      return $cadena;
    }
     //--------------- CONVERTIR LA FECHA EN TEXTO ---------------//
    public function __convertDateToLetter($date = NULL)
    { 
      $fecha = substr($date, 0, 10);
      $numeroDia = date('d', strtotime($date));
      $dia = date('l', strtotime($date));
      $mes = date('F', strtotime($date));
      $anio = date('Y', strtotime($date));
      $dias_ES = array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo");
      $dias_EN = array("Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday");
      $nombredia = str_replace($dias_EN, $dias_ES, $dia);
      $meses_ES = array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
      $meses_EN = array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
      $nombreMes = str_replace($meses_EN, $meses_ES, $mes);
      // $fechaText = $nombredia." ".$numeroDia." de ".$nombreMes." de ".$anio;
      // $fechaText = $nombreMes." ".$numeroDia.", ".$anio;
      $fechaText = $nombreMes.", ".$anio;
      return $fechaText;
    }
  }
