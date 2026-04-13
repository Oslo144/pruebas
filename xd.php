<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primera Página - Programación Web</title>
</head>
<body>
    <h1>Primera Página</h1>

    <?php

    echo "<h3>Ejercicio 1</h3>";

    $edad = 15;sss
    $acompanado = 1;

    if ($edad < 0) {
        echo "Edad inválida<br>";
    } else {
        if ($edad > 120) {
            echo "Edad inválida<br>";
        } else {
            if ($acompanado != 0) {
                if ($acompanado != 1) {
                    echo "Valor inválido<br>";
                } else {
                    if ($edad < 13) {
                        echo "Solo G y PG<br>";
                        echo "Puede ver PG-13<br>";
                    } else {
                        if ($edad < 18) {
                            echo "Hasta PG-13<br>";
                            echo "Acceso limitado a R<br>";
                        } else {
                            echo "Acceso total<br>";
                        }
                    }
                }
            } else {
                if ($edad < 13) {
                    echo "Solo G y PG<br>";
                    echo "No puede ver PG-13<br>";
                } else {
                    if ($edad < 18) {
                        echo "Hasta PG-13<br>";
                        echo "Sin acceso a R<br>";
                    } else {
                        echo "Acceso total<br>";
                    }
                }
            }
        }
    }

  echo "<h3>Ejercicio 2</h3>";

$nivel = 12;
$dinero = 5000;
$dias = 2;

if ($nivel < 0) {
    echo "Nivel inválido<br>";
} else {
    if ($nivel > 100) {
        echo "Nivel inválido<br>";
    } else {
        if ($dinero < 0) {
            echo "Dinero inválido<br>";
        } else {
            if ($dias < 1) {
                echo "Día inválido<br>";
            } else {
                if ($dias > 7) {
                    echo "Día inválido<br>";
                } else {

                    if ($nivel < 5) {
                        if ($dinero >= 1000) {
                            echo "Pistola disponible<br>";
                            echo "Entrega: 3 días<br>";
                        } else {
                            echo "Dinero insuficiente<br>";
                        }
                    } else {
                        if ($nivel < 15) {
                            if ($dinero >= 4000) {
                                echo "Subfusil disponible<br>";
                                if ($dias <= 3) {
                                    echo "Entrega rápida<br>";
                                } else {
                                    echo "Entrega normal<br>";
                                }
                            } else {
                                echo "Dinero insuficiente<br>";
                            }
                        } else {
                            if ($dinero >= 8000) {
                                echo "Rifle disponible<br>";
                                if ($dias <= 2) {
                                    echo "Entrega inmediata<br>";
                                } else {
                                    echo "Entrega programada<br>";
                                }
                            } else {
                                echo "Dinero insuficiente<br>";
                            }
                        }
                    }

                }
            }
        }
    }
}


    echo "<h3>Ejercicio 3</h3>";

    $prom = 82;
    $beca = 1;

    if ($prom < 0) {
        echo "Inválido<br>";
    } else {
        if ($prom > 100) {
            echo "Inválido<br>";
        } else {
            if ($beca != 0) {
                if ($beca != 1) {
                    echo "Valor inválido<br>";
                } else {
                    if ($prom >= 90) {
                        echo "Ingreso directo<br>";
                        echo "Beca completa<br>";
                    } else {
                        if ($prom >= 70) {
                            echo "Ingreso con nivelación<br>";
                            echo "Evaluación de beca<br>";
                        } else {
                            echo "Rechazado<br>";
                        }
                    }
                }
            } else {
                if ($prom >= 90) {
                    echo "Ingreso directo sin beca<br>";
                } else {
                    if ($prom >= 70) {
                        echo "Ingreso con nivelación<br>";
                    } else {
                        echo "Rechazado<br>";
                    }
                }
            }
        }
    }

    echo "<h3>Ejercicio 4</h3>";

    $edad = 16;
    $permiso = 0;

    if ($edad < 0) {
        echo "Error<br>";
    } else {
        if ($edad > 120) {
            echo "Error<br>";
        } else {
            if ($permiso != 0) {
                if ($permiso != 1) {
                    echo "Valor inválido<br>";
                } else {
                    if ($edad < 13) {
                        echo "Solo infantil<br>";
                    } else {
                        if ($edad < 18) {
                            echo "Juvenil<br>";
                            echo "Puede acceder a +18<br>";
                        } else {
                            echo "Acceso total<br>";
                        }
                    }
                }
            } else {
                if ($edad < 13) {
                    echo "Solo infantil<br>";
                } else {
                    if ($edad < 18) {
                        echo "Juvenil<br>";
                        echo "Contenido +18 bloqueado<br>";
                    } else {
                        echo "Acceso total<br>";
                    }
                }
            }
        }
    }

    echo "<h3>Ejercicio 5</h3>";

    $edad = 7;
    $dinero = 30;

    if ($edad < 0) {
        echo "Error<br>";
    } else {
        if ($edad > 120) {
            echo "Error<br>";
        } else {
            if ($dinero < 0) {
                echo "Dinero inválido<br>";
            } else {
                if ($edad <= 5) {
                    echo "Juguetes básicos<br>";
                } else {
                    if ($edad <= 10) {
                        echo "Juguetes intermedios<br>";
                        if ($dinero >= 50) {
                            echo "Puede comprar premium<br>";
                        } else {
                            echo "Solo básicos<br>";
                        }
                    } else {
                        echo "Juegos avanzados<br>";
                    }
                }
            }
        }
    }

    echo "<h3>Ejercicio 6</h3>";

    $hora = 20;
    $vip = 1;

    if ($hora < 0) {
        echo "Error<br>";
    } else {
        if ($hora > 23) {
            echo "Error<br>";
        } else {
            if ($vip != 0) {
                if ($vip != 1) {
                    echo "Valor inválido<br>";
                } else {
                    if ($hora < 12) {
                        echo "Mañana<br>";
                    } else {
                        if ($hora < 18) {
                            echo "Tarde<br>";
                        } else {
                            echo "Noche<br>";
                        }
                    }
                    echo "Acceso VIP<br>";
                }
            } else {
                if ($hora < 12) {
                    echo "Mañana<br>";
                } else {
                    if ($hora < 18) {
                        echo "Tarde<br>";
                    } else {
                        echo "Noche<br>";
                    }
                }
                echo "Acceso normal<br>";
            }
        }
    }

    echo "<h3>Ejercicio 7</h3>";

    $dias = 18;
    $clima = 1;

    if ($dias < 0) {
        echo "Error<br>";
    } else {
        if ($clima != 0) {
            if ($clima != 1) {
                echo "Valor inválido<br>";
            } else {
                if ($dias <= 10) {
                    echo "Oruga<br>";
                } else {
                    if ($dias <= 30) {
                        echo "Crisálida<br>";
                        echo "Desarrollo rápido<br>";
                    } else {
                        echo "Mariposa<br>";
                    }
                }
            }
        } else {
            if ($dias <= 30) {
                echo "Crisálida<br>";
                echo "Desarrollo lento<br>";
            } else {
                echo "Mariposa<br>";
            }
        }
    }

    echo "<h3>Ejercicio 8</h3>";

    $velocidad = 90;
    $zona = 1;

    if ($velocidad < 0) {
        echo "Error<br>";
    } else {
        if ($zona != 0) {
            if ($zona != 1) {
                echo "Valor inválido<br>";
            } else {
                if ($velocidad <= 40) {
                    echo "Velocidad baja<br>";
                } else {
                    if ($velocidad <= 80) {
                        echo "Velocidad permitida<br>";
                    } else {
                        echo "Exceso de velocidad<br>";
                        echo "Multa alta<br>";
                    }
                }
            }
        } else {
            if ($velocidad > 80) {
                echo "Exceso de velocidad<br>";
                echo "Multa normal<br>";
            }
        }
    }

    echo "<h3>Ejercicio 9</h3>";

    $velocidad = 95;
    $ciudad = 2;

    if ($velocidad < 0) {
        echo "Error<br>";
    } else {
        if ($ciudad != 1) {
            if ($ciudad != 2) {
                if ($ciudad != 3) {
                    echo "Ciudad inválida<br>";
                } else {
                    echo "Ciudad C<br>";
                }
            } else {
                echo "Ciudad B<br>";
            }
        } else {
            echo "Ciudad A<br>";
        }

        if ($velocidad <= 60) {
            echo "Sin infracción<br>";
        } else {
            if ($velocidad <= 80) {
                echo "Infracción leve<br>";
            } else {
                echo "Infracción grave<br>";
            }
        }
    }

    echo "<h3>Ejercicio 10</h3>";

    $asistencia = 85;
    $tareas = 1;

    if ($asistencia < 0) {
        echo "Error<br>";
    } else {
        if ($asistencia > 100) {
            echo "Error<br>";
        } else {
            if ($tareas != 0) {
                if ($tareas != 1) {
                    echo "Valor inválido<br>";
                } else {
                    if ($asistencia >= 90) {
                        echo "Excelente asistencia<br>";
                        echo "Aprobado<br>";
                    } else {
                        if ($asistencia >= 70) {
                            echo "Asistencia regular<br>";
                            echo "Puede aprobar<br>";
                        } else {
                            echo "Reprobado por asistencia<br>";
                        }
                    }
                }
            } else {
                if ($asistencia >= 70) {
                    echo "Riesgo de reprobar<br>";
                } else {
                    echo "Reprobado por asistencia<br>";
                }
            }
        }
    }

    ?>

</body>
</html>
