<?php
header('Content-Type: text/xml; charset=utf-8');

class ClasificadorGeomecanico {
    // Definimos diccionarios con "pesos" o frases más largas
    private $patrones = [
        'Sostenimiento Activo' => [
            'perno', 'split set', 'helicoidal', 'swellex', 'hydrabolt', 
            'anclaje', 'barra', 'inyectado', 'resina', 'cartucho'
        ],
        'Sostenimiento Pasivo' => [
            'malla', 'electrosoldada', 'cimbra', 'cuadro de madera', 
            'viga H', 'puntal', 'eslabonada', 'gata'
        ],
        'Sostenimiento con Shotcrete' => [
            'shotcrete', 'concreto lanzado', 'fibra metalica', 'via humeda', 
            'via seca', 'shocrete', 'lanzado'
        ],
        'Sostenimiento de Relleno' => [
            'relleno', 'detritico', 'hidraulico', 'cementado', 'pasta', 'pirca'
        ]
    ];

    public function clasificar($texto) {
        $texto = mb_strtolower($texto);
        $puntuaciones = array_fill_keys(array_keys($this->patrones), 0);

        foreach ($this->patrones as $categoria => $terminos) {
            foreach ($terminos as $termino) {
                // Buscamos si el término (palabra o frase) existe en la descripción
                if (strpos($texto, $termino) !== false) {
                    // Si el texto es largo o muy específico (como 'split set'), le damos más peso
                    $puntuaciones[$categoria] += (strlen($termino) > 5) ? 2 : 1;
                }
            }
        }

        // Si el texto habla de pernos Y malla, podemos forzar una regla:
        if ($puntuaciones['Sostenimiento Activo'] > 0 && $puntuaciones['Sostenimiento Pasivo'] > 0) {
            // Regla minera: El perno suele mandar en la clasificación de seguridad
            return "Sostenimiento Combinado (Activo/Pasivo)";
        }

        arsort($puntuaciones);
        $ganador = key($puntuaciones);

        return ($puntuaciones[$ganador] > 0) ? $ganador : "Por definir / Revisar";
    }
}

$texto = isset($_GET['desc']) ? $_GET['desc'] : '';
$obj = new ClasificadorGeomecanico();
$resultado = $obj->clasificar($texto);

echo "<?xml version='1.0' encoding='UTF-8'?><root><tipo>$resultado</tipo></root>";
?>