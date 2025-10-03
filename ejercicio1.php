<?php require __DIR__ . '/includes/header.php'; ?>

<h2>Ordenar Lista con Bubble Sort</h2>
<p>Ordena un array de números de forma descendente usando Bubble Sort.</p>

<?php

// funcion para ordenar descendentemente
function bubbleSortDesc(&$arr)
{
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] < $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
}

$numeros = [34, -5, 90, 23, 90, -12, 0, 45];
$original = $numeros;
bubbleSortDesc($numeros);
?>

<div class="card">
    <p><strong>Lista:</strong></p>
    <ul>
        <?php foreach ($original as $num) : ?>
            <li><?php echo $num; ?></li>
        <?php endforeach; ?>
    </ul>

    <p><strong>Lista ordenada descendentemente:</strong></p>
    <ul>
        <?php foreach ($numeros as $num) : ?>
            <li><?php echo $num; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
