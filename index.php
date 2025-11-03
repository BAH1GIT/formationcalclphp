<?php
function calculs($a, $b, $op)
{
    if ($op === '+') {
        return $a + $b;
    } elseif ($op === '-') {
        return $a - $b;
    } elseif ($op === '*') {
        return $a * $b;
    } elseif ($op === '/') {
        return ($b == 0) ? 'la division par 0 est impossible' : $a / $b ;
    } else {
        return 'operation inconu';
    }
}
$resultat = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['a'];
    $b = $_POST['b'];
    $op = $_POST['operation'];

    switch ($op) {
        case 'addition':        $op = '+'; break;
        case 'soustraction':    $op = '-'; break;
        case 'multiplication':  $op = '*'; break;
        case 'division':        $op = '/'; break;
        default:                $op = '?'; break;
    }
    // echo "<h3>Resultat est: return </h3>";
    $resultat = calculs($a, $b, $op);
}


?>


<form method="POST">
    <input type="number" name="a" placeholder="Premier nombre" required>
    <input type="number" name="b" placeholder="Deuxième nombre" required>
    <select name="operation">
        <option value="addition">+</option>
        <option value="soustraction">-</option>
        <option value="multiplication">*</option>
        <option value="division">/</option>
    </select>
    <button type="submit">Calculer</button>
</form>


<?php if ($resultat !== null): ?>
    <h3>Résultat : <?= $resultat ?></h3>
<?php endif; ?>