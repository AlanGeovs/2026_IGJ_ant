<?php defined('BASEPATH') OR exit('No direct script access allowed');
  class UGJModel extends CI_Model
  {
    function __construct()
    {
      parent::__construct(); $this -> load -> database();
    }
    //--------------- FUNCIÓN PARA INSERTAR DATOS ---------------//
    public function __insert($tabla = NULL, $data = NULL)
    {
      $query = $this -> db -> insert($tabla, $data);
      if ($query)
      {
        return "true";
      } else {
        return "false";
      }
      $query = null;
      $query -> close();
    }
    //--------------- FUNCIÓN PARA ACTUALIZAR | SOLO UN CAMPO | COMPARANDO SOLO UN CAMPO---------------//
    public function __updateOne($tabla = NULL, $campo1 = NULL, $valor1 = NULL, $campo2 = NULL, $valor2 = NULL)
    {
      $query = $this -> db -> query("UPDATE ".$tabla." SET ".$campo1." = ".$valor1." WHERE ".$campo2." = '".$valor2."'");
      if ($query)
      {
        return "true";
      } else {
        return "false";
      }
      $query = null;
      $query -> close();
    }
    //--------------- FUNCIÓN PARA ACTUALIZAR | TODO EL REGISTRO | COMPARANDO SOLO UN CAMPO---------------//
    public function __updateWhere1($tabla = NULL, $campo = NULL, $valor = NULL, $registro = NULL)
    {
      $query = $this -> db -> where($campo, $valor);
      $query = $this -> db -> update($tabla, $registro);
      if ($query)
      {
        return "true";
      } else {
        return "false";
      }
      $query -> close();
      $query = null;
    }
    //--------------- FUNCIÓN PARA OBTENER | TODOS LOS REGISTROS | DE VARIAS TABLAS | COMPARANDO UNO O ALGUNOS CAMPOS | CON LIMITE | ORDENADOS O NO | AGRUPADOS O NO ---------------//
    public function __getAll($select = NULL, $tabla1 = NULL, $numeroCampos = NULL, $campo1 = NULL, $operation1 = NULL, $valor1 = NULL, $campo2 = NULL, $operation2 = NULL, $valor2 = NULL, $campo3 = NULL, $operation3 = NULL, $valor3 = NULL, $campo4 = NULL, $operation4 = NULL, $valor4 = NULL, $campo5 = NULL, $operation5 = NULL, $valor5 = NULL, $campo6 = NULL, $operation6 = NULL, $valor6 = NULL, $campo7 = NULL, $operation7 = NULL, $valor7 = NULL, $campo8 = NULL, $operation8 = NULL, $valor8 = NULL, $campo9 = NULL, $operation9 = NULL, $valor9 = NULL, $campo10 = NULL, $operation10 = NULL, $valor10 = NULL, $campoOrderBy = NULL, $order = NULL, $base = NULL, $tope = NULL, $campoGroupBy = NULL)
    {
      $respuesta = array();
      if(is_numeric($numeroCampos)){
        if (is_numeric($base) && $base >= 0) {
          if (!empty($campoOrderBy)) {
            if(!empty($campoGroupBy)){
              if (!empty($numeroCampos) != 0) {
                if ($numeroCampos == 1) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                } elseif ($numeroCampos == 2) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                } elseif ($numeroCampos == 3) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                } else {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                }
              } else {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
              }
            } else {
              if (!empty($numeroCampos) != 0) {
                if ($numeroCampos == 1) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                } elseif ($numeroCampos == 2) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                } elseif ($numeroCampos == 3) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                } else {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                }
              } else {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
              }
            }
          } else {
            if(!empty($campoGroupBy)){
              if (!empty($numeroCampos) != 0) {
                if ($numeroCampos == 1) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                } elseif ($numeroCampos == 2) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                } elseif ($numeroCampos == 3) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                } else {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                }
              } else {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
              }
            } else {
              if (!empty($numeroCampos) != 0) {
                if ($numeroCampos == 1) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' LIMIT $base, $tope");
                } elseif ($numeroCampos == 2) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' LIMIT $base, $tope");
                } elseif ($numeroCampos == 3) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' LIMIT $base, $tope");
                } else {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' LIMIT $base, $tope");
                }
              } else {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." LIMIT $base, $tope");
              }
            }
          }
        } else {
          if (!empty($campoOrderBy)) {
            if(!empty($campoGroupBy)){
              if (!empty($numeroCampos) != 0) {
                if ($numeroCampos == 1) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order");
                } elseif ($numeroCampos == 2) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                } elseif ($numeroCampos == 3) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                } else {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                }
              } else {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
              }
            } else {
              if (!empty($numeroCampos) != 0) {
                if ($numeroCampos == 1) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' ORDER BY ".$campoOrderBy." $order ");
                } elseif ($numeroCampos == 2) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' ORDER BY ".$campoOrderBy." $order ");
                } elseif ($numeroCampos == 3) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' ORDER BY ".$campoOrderBy." $order ");
                } else {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' ORDER BY ".$campoOrderBy." $order ");
                }
              } else {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." ORDER BY ".$campoOrderBy." $order ");
              }
            }
          } else {
            if(!empty($campoGroupBy)){
              if (!empty($numeroCampos) != 0) {
                if ($numeroCampos == 1) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy);
                } elseif ($numeroCampos == 2) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy);
                } elseif ($numeroCampos == 3) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy);
                } else {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy);
                }
              } else {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." GROUP BY ".$campoGroupBy);
              }
            } else {
              if (!empty($numeroCampos) != 0) {
                if ($numeroCampos == 1) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."'");
                } elseif ($numeroCampos == 2) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."'");
                } elseif ($numeroCampos == 3) {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."'");
                } else {
                  $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."'");
                }
              } else {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1);
              }
            }
          }
        }
        if ($query -> num_rows() > 0)
        {
          foreach ($query -> result() as $row)
          {
            $respuesta[] = $row;
          }
          return $respuesta;
        } else {
          return FALSE;
        }
      } else {
        return FALSE;
      }
      $query -> close;
      $query = NULL;
    }
    //--------------- FUNCIÓN PARA OBTENER | TODOS LOS REGISTROS | DE VARIAS TABLAS | COMPARANDO UNO O ALGUNOS CAMPOS | CON LIMITE | ORDENADOS O NO | AGRUPADOS O NO ---------------//
    public function __getAllInner($select = NULL, $numeroTablas = NULL, $tabla1 = NULL, $tabla2 = NULL, $campo1Tabla = NULL, $campo2Tabla = NULL, $tabla3 = NULL, $campo3Tabla = NULL, $campo4Tabla = NULL, $tabla4 = NULL, $campo5Tabla = NULL, $campo6Tabla = NULL, $numeroCampos = NULL, $campo1 = NULL, $operation1 = NULL, $valor1 = NULL, $campo2 = NULL, $operation2 = NULL, $valor2 = NULL, $campo3 = NULL, $operation3 = NULL, $valor3 = NULL, $campo4 = NULL, $operation4 = NULL, $valor4 = NULL, $campo5 = NULL, $operation5 = NULL, $valor5 = NULL, $campo6 = NULL, $operation6 = NULL, $valor6 = NULL, $campo7 = NULL, $operation7 = NULL, $valor7 = NULL, $campo8 = NULL, $operation8 = NULL, $valor8 = NULL, $campo9 = NULL, $operation9 = NULL, $valor9 = NULL, $campo10 = NULL, $operation10 = NULL, $valor10 = NULL, $campoOrderBy = NULL, $order = NULL, $base = NULL, $tope = NULL, $campoGroupBy = NULL)
    {
      $respuesta = array();
      if(is_numeric($numeroCampos)){
        if(!empty($numeroTablas) && is_numeric($numeroTablas)){
          if ($numeroTablas == 2) {
            if (is_numeric($base) && $base >= 0) {
              if (!empty($campoOrderBy)) {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                  }
                }
              } else {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." LIMIT $base, $tope");
                  }
                }
              }
            }
            else {
              if (!empty($campoOrderBy)) {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' ORDER BY ".$campoOrderBy." $order ");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' ORDER BY ".$campoOrderBy." $order ");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' ORDER BY ".$campoOrderBy." $order ");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' ORDER BY ".$campoOrderBy." $order ");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." ORDER BY ".$campoOrderBy." $order ");
                  }
                }
              } else {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy);
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy);
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy);
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy);
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." GROUP BY ".$campoGroupBy);
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."'");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."'");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."'");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."'");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla);
                  }
                }
              }
            }
          }
          elseif ($numeroTablas == 3) {
            if (is_numeric($base) && $base >= 0) {
              if (!empty($campoOrderBy)) {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                  }
                }
              } else {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." LIMIT $base, $tope");
                  }
                }
              }
            }
            else {
              if (!empty($campoOrderBy)) {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' ORDER BY ".$campoOrderBy." $order ");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' ORDER BY ".$campoOrderBy." $order ");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' ORDER BY ".$campoOrderBy." $order ");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' ORDER BY ".$campoOrderBy." $order ");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." ORDER BY ".$campoOrderBy." $order ");
                  }
                }
              } else {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy);
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy);
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy);
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy);
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." GROUP BY ".$campoGroupBy);
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."'");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."'");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."'");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."'");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla);
                  }
                }
              }
            }
          }
          elseif ($numeroTablas == 4) {
            if (is_numeric($base) && $base >= 0) {
              if (!empty($campoOrderBy)) {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." ORDER BY ".$campoOrderBy." $order LIMIT $base, $tope");
                  }
                }
              } else {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." GROUP BY ".$campoGroupBy." LIMIT $base, $tope");
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' LIMIT $base, $tope");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' LIMIT $base, $tope");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' LIMIT $base, $tope");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' LIMIT $base, $tope");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." LIMIT $base, $tope");
                  }
                }
              }
            }
            else {
              if (!empty($campoOrderBy)) {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." GROUP BY ".$campoGroupBy." ORDER BY ".$campoOrderBy." $order ");
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' ORDER BY ".$campoOrderBy." $order ");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' ORDER BY ".$campoOrderBy." $order ");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' ORDER BY ".$campoOrderBy." $order ");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' ORDER BY ".$campoOrderBy." $order ");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." ORDER BY ".$campoOrderBy." $order ");
                  }
                }
              } else {
                if(!empty($campoGroupBy)){
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' GROUP BY ".$campoGroupBy);
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' GROUP BY ".$campoGroupBy);
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' GROUP BY ".$campoGroupBy);
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' GROUP BY ".$campoGroupBy);
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." GROUP BY ".$campoGroupBy);
                  }
                } else {
                  if (!empty($numeroCampos) != 0) {
                    if ($numeroCampos == 1) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."'");
                    } elseif ($numeroCampos == 2) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."'");
                    } elseif ($numeroCampos == 3) {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."'");
                    } else {
                      $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."'");
                    }
                  } else {
                    $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla);
                  }
                }
              }
            }
          }
          else {
            return FALSE;
          }
          if ($query -> num_rows() > 0)
          {
            foreach ($query -> result() as $row)
            {
              $respuesta[] = $row;
            }
            return $respuesta;
          } else {
            return FALSE;
          }
        }
        else {
          return FALSE;
        }
      }
      else {
        return FALSE;
      }
      $query -> close;
      $query = NULL;
    }
    //--------------- FUNCIÓN PARA OBTENER | SOLO UN REGISTRO | DE UNA TABLA | COMPARANDO UNO O ALGUNOS CAMPOS ---------------//
    public function __getRow($select = NULL, $tabla = NULL, $numeroCampos = NULL, $campo1 = NULL, $operation1 = NULL, $valor1 = NULL, $campo2 = NULL, $operation2 = NULL, $valor2 = NULL, $campo3 = NULL, $operation3 = NULL, $valor3 = NULL, $campo4 = NULL, $operation4 = NULL, $valor4 = NULL, $campo5 = NULL, $operation5 = NULL, $valor5 = NULL, $campo6 = NULL, $operation6 = NULL, $valor6 = NULL, $campo7 = NULL, $operation7 = NULL, $valor7 = NULL, $campo8 = NULL, $operation8 = NULL, $valor8 = NULL, $campo9 = NULL, $operation9 = NULL, $valor9 = NULL, $campo10 = NULL, $operation10 = NULL, $valor10 = NULL)
    {
      if (is_numeric($numeroCampos)) {
        if (!empty($numeroCampos) != 0) {
          if ($numeroCampos == 1) {
            $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla." WHERE ".$campo1." ".$operation1." '".$valor1."'");
          } elseif ($numeroCampos == 2) {
            $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."'");
          } elseif ($numeroCampos == 3) {
            $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."'");
          } elseif ($numeroCampos == 4) {
            $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."'");
          } elseif ($numeroCampos == 5) {
            $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' AND ".$campo5." ".$operation5." '".$valor5."'");
          } elseif ($numeroCampos == 6) {
            $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' AND ".$campo5." ".$operation5." '".$valor5."' AND ".$campo6." ".$operation6." '".$valor6."'");
          } elseif ($numeroCampos == 7) {
            $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' AND ".$campo5." ".$operation5." '".$valor5."' AND ".$campo6." ".$operation6." '".$valor6."' AND ".$campo7." ".$operation7." '".$valor7."'");
          } elseif ($numeroCampos == 8) {
            $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' AND ".$campo5." ".$operation5." '".$valor5."' AND ".$campo6." ".$operation6." '".$valor6."' AND ".$campo7." ".$operation7." '".$valor7."' AND ".$campo8." ".$operation8." '".$valor8."'");
          } elseif ($numeroCampos == 9) {
            $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' AND ".$campo5." ".$operation5." '".$valor5."' AND ".$campo6." ".$operation6." '".$valor6."' AND ".$campo7." ".$operation7." '".$valor7."' AND ".$campo8." ".$operation8." '".$valor8."' AND ".$campo9." ".$operation9." '".$valor9."'");
          } else {
            $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."' AND ".$campo5." ".$operation5." '".$valor5."' AND ".$campo6." ".$operation6." '".$valor6."' AND ".$campo7." ".$operation7." '".$valor7."' AND ".$campo8." ".$operation8." '".$valor8."' AND ".$campo9." ".$operation9." '".$valor9."' AND ".$campo10." ".$operation10." '".$valor10."'");
          }
        } else {
          $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla);
        }
        if ($query -> num_rows() > 0) {
          return $query -> row();
        } else {
          return FALSE;
        }
      } else {
        return FALSE;
      }
      $query -> close;
      $query = NULL;
    }
    //--------------- FUNCIÓN PARA OBTENER | SOLO UN REGISTRO | DE VARIAS TABLAS | COMPARANDO UNO O ALGUNOS CAMPOS ---------------//
    public function __getRowInner($select = NULL, $numeroTablas = NULL, $tabla1 = NULL, $tabla2 = NULL, $campo1Tabla = NULL, $campo2Tabla = NULL, $tabla3 = NULL, $campo3Tabla = NULL, $campo4Tabla = NULL, $tabla4 = NULL, $campo5Tabla = NULL, $campo6Tabla = NULL, $numeroCampos = NULL, $campo1 = NULL, $operation1 = NULL, $valor1 = NULL, $campo2 = NULL, $operation2 = NULL, $valor2 = NULL, $campo3 = NULL, $operation3 = NULL, $valor3 = NULL, $campo4 = NULL, $operation4 = NULL, $valor4 = NULL, $campo5 = NULL, $operation5 = NULL, $valor5 = NULL, $campo6 = NULL, $operation6 = NULL, $valor6 = NULL, $campo7 = NULL, $operation7 = NULL, $valor7 = NULL, $campo8 = NULL, $operation8 = NULL, $valor8 = NULL, $campo9 = NULL, $operation9 = NULL, $valor9 = NULL, $campo10 = NULL, $operation10 = NULL, $valor10 = NULL)
    {
      if(is_numeric($numeroCampos)){
        if(!empty($numeroTablas) && is_numeric($numeroTablas)){
          if ($numeroTablas == 2) {
            if (!empty($numeroCampos) != 0) {
              if ($numeroCampos == 1) {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."'");
              } elseif ($numeroCampos == 2) {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."'");
              } elseif ($numeroCampos == 3) {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."'");
              } else {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."'");
              }
            } else {
              $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla);
            }
          }
          elseif ($numeroTablas == 3) {
            if (!empty($numeroCampos) != 0) {
              if ($numeroCampos == 1) {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."'");
              } elseif ($numeroCampos == 2) {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."'");
              } elseif ($numeroCampos == 3) {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."'");
              } else {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." '".$valor4."'");
              }
            } else {
              $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla);
            }
          }
          elseif ($numeroTablas == 4) {
            if (!empty($numeroCampos) != 0) {
              if ($numeroCampos == 1) {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."'");
              } elseif ($numeroCampos == 2) {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."'");
              } elseif ($numeroCampos == 3) {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."'");
              } else {
                $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla." WHERE ".$campo1." ".$operation1." '".$valor1."' AND ".$campo2." ".$operation2." '".$valor2."' AND ".$campo3." ".$operation3." '".$valor3."' AND ".$campo4." ".$operation4." ".$valor4."'");
              }
            } else {
              $query = $this -> db -> query("SELECT ".$select." FROM ".$tabla1." INNER JOIN ".$tabla2." ON ".$campo1Tabla." = ".$campo2Tabla." INNER JOIN ".$tabla3." ON ".$campo3Tabla." = ".$campo4Tabla." INNER JOIN ".$tabla4." ON ".$campo5Tabla." = ".$campo6Tabla);
            }
          }
          else {
            return FALSE;
          }
          if ($query -> num_rows() > 0)
          {
            return $query -> row();
          } else {
            return FALSE;
          }
        }
        else {
          return FALSE;
        }
      }
      else {
        return FALSE;
      }
      $query -> close;
      $query = NULL;
    }
    // --------------- obtener todos los registros comparando 4 campos iguales (id) --------------- //
    public function getAllWhere4Iqual($select = NULL, $tabla = NULL, $campo = NULL, $valor1 = NULL, $valor2 = NULL, $valor3 = NULL, $valor4 = NULL)
    {
      $respuesta = array();
      $query = $this -> db -> query("SELECT $select FROM $tabla
        WHERE $campo = '".$valor1."'
        OR $campo = '".$valor2."'
        OR $campo = '".$valor3."'
        OR $campo = '".$valor4."'");
      if ($query -> num_rows() > 0) {
        foreach ($query -> result() as $row) {
          $respuesta[] = $row;
        }
        return $respuesta;
      }else {
        return false;
      }
      $query -> close();
      $query = NULL;
    }
  }
