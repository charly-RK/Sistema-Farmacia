<?php
/**
 * Search Product Action Dispatcher
 */
$nombreP = isset($_POST['nombreP']) ? trim($_POST['nombreP']) : (isset($_GET['nombreP']) ? trim($_GET['nombreP']) : '');
header("Location: ../Vista/buscar.php?nombreP=" . urlencode($nombreP));
exit;
?>
