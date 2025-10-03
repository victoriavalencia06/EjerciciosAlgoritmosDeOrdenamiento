<?php require __DIR__ . '/includes/header.php'; ?>

<h2>Ordenar Lista con Merge Sort</h2>
<p>Ordena un array de palabras alfabéticamente usando Merge Sort.</p>

<?php
// funcion principal que divide la lista y llama a merge
function mergeSort($arr)
{
    if (count($arr) <= 1) {
        return $arr;
    }

    $middle = intdiv(count($arr), 2);

    $left = array_slice($arr, 0, $middle);
    $right = array_slice($arr, $middle);

    $left = mergeSort($left);
    $right = mergeSort($right);

    return merge($left, $right);
}

// esta funcion mezcla dos listas ya ordenadas
function merge($left, $right)
{
    $result = [];

    while (count($left) > 0 && count($right) > 0) {
        if (strcasecmp($left[0], $right[0]) <= 0) {
            $result[] = array_shift($left);
        } else {
            $result[] = array_shift($right);
        }
    }

    return array_merge($result, $left, $right);
}

$palabras = ["Manzana", "pera", "Banana", "kiwi", "uva", "Naranja", "mango"];
$original = $palabras;

$ordenadas = mergeSort($palabras);
?>

<div class="card">
    <p><strong>Lista:</strong></p>
    <ul>
        <?php foreach ($original as $palabra) : ?>
            <li><?php echo $palabra; ?></li>
        <?php endforeach; ?>
    </ul>

    <p><strong>Lista ordenada alfabéticamente:</strong></p>
    <ul>
        <?php foreach ($ordenadas as $palabra) : ?>
            <li><?php echo $palabra; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
