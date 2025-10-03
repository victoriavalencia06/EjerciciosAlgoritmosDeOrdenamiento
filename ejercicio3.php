<?php require __DIR__ . '/includes/header.php'; ?>

<h2>Ordenar Lista con Insertion Sort</h2>
<p>Ordena un array de nombres en orden alfabético usando Insertion Sort.</p>

<?php
function insertionSort(&$arr)
{
    $n = count($arr);
    for ($i = 1; $i < $n; $i++) {
        $key = $arr[$i];
        $j = $i - 1;

        // mientras el elemento anterior sea mas grande, lo muevo a la derecha
        while ($j >= 0 && strcasecmp($arr[$j], $key) > 0) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }
        $arr[$j + 1] = $key;
    }
}

$nombres = ["Carlos", "ana", "Pedro", "lucia", "María", "sofia", "Andrés"];
$original = $nombres;

insertionSort($nombres);
?>

<div class="card">
    <p><strong>Lista:</strong></p>
    <ul>
        <?php foreach ($original as $nombre) : ?>
            <li><?php echo $nombre; ?></li>
        <?php endforeach; ?>
    </ul>

    <p><strong>Lista ordenada alfabéticamente:</strong></p>
    <ul>
        <?php foreach ($nombres as $nombre) : ?>
            <li><?php echo $nombre; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
