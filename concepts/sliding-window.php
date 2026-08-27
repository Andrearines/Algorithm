<?php

/**
 * Clase slidingWindow - Implementa el patrón "Ventana Deslizante" (Sliding Window)
 *
 * Técnica: Usa dos punteros ($start y $end) que forman una "ventana" sobre el array.
 * El puntero derecho ($end) siempre avanza, y el izquierdo ($start) solo avanza
 * cuando se detecta un duplicado, "deslizando" la ventana hacia la derecha.
 *
 * Complejidad: O(n) tiempo, O(k) espacio (k = caracteres únicos)
 */
class slidingWindow
{

    /** @var array Lista de caracteres sobre la que se aplica el algoritmo */
    public array $list;

    /**
     * Constructor: recibe un array de caracteres
     * Ejemplo: new slidingWindow(['a', 'b', 'c', 'b', 'd', 'a'])
     *
     * @param array $data - Array de caracteres a procesar
     */
    public function __construct(array $data)
    {
        $this->list = $data; // Almacena el array de entrada
    }

    /**
     * Encuentra la subcadena contigua más larga sin caracteres repetidos.
     *
     * Ejemplo: ['a','b','c','b','d','a'] → ['c','b','d','a'] (longitud 4)
     *
     * @return array - La subcadena más larga sin duplicados
     */
    public function longest_unique_substring()
    {
        // $seen actúa como un "set" (conjunto) que almacena los caracteres
        // que están DENTRO de la ventana actual. Si un carácter está en $seen,
        // significa que ya existe en la ventana → hay duplicado.
        $seen = [];

        // $start = puntero IZQUIERDO de la ventana (inicio)
        $start = 0;

        // $best = longitud de la mejor subcadena encontrada hasta ahora
        $best = 0;

        // $best_start = posición donde EMPIEZA la mejor subcadena
        $best_start = 0;

        // $end = puntero DERECHO de la ventana (final)
        // El for mueve $end de izquierda a derecha, expandiendo la ventana
        // Recorre cada elemento del array uno por uno
        for ($end = 0; $end < count($this->list); $end++) {

            // ¿El carácter actual ($this->list[$end]) ya está en la ventana?
            // in_array() busca si el valor existe dentro del array $seen
            // Si SÍ existe → hay duplicado → hay que CONTRAER la ventana desde la izquierda
            while (in_array($this->list[$end], $seen)) {

                // array_search() busca el valor $this->list[$start] en $seen
                // y devuelve su KEY (posición) para poder eliminarlo
                $key = array_search($this->list[$start], $seen);

                // array_splice() elimina 1 elemento en la posición $key de $seen
                // Esto "saca" el carácter más a la izquierda de la ventana
                array_splice($seen, $key, 1);

                // Mover el puntero izquierdo hacia la derecha (contraer ventana)
                $start++;

                // El while se repite hasta que el duplicado ya no esté en $seen
            }

            // Ya no hay duplicados → agregamos el carácter actual a la ventana
            $seen[] = $this->list[$end];

            // Verificamos si la ventana actual es MÁS GRANDE que la mejor encontrada
            // La longitud de la ventana es: $end - $start + 1
            if ($end - $start + 1 > $best) {
                // Actualizamos la mejor longitud
                $best = $end - $start + 1;
                // Guardamos dónde empieza esta mejor subcadena
                $best_start = $start;
            }
        }
        // Fin del for: ya recorrimos todo el array

        // array_slice() extrae una porción del array original
        // Desde $best_start, tomando $best elementos
        // Esto nos da la subcadena más larga sin repetidos
        return array_slice($this->list, $best_start, $best);
    }
}