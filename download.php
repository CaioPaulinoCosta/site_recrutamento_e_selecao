<?php
// Recupera o ID do registro enviado via parâmetro GET
if (isset($_GET['id'])) {
    $id = $_GET['id'];

// Obtém o caminho do arquivo do banco de dados
$con = mysqli_connect('localhost', 'root', '', 'patricapaulino_rh');
$query = "SELECT curriculum_file, curriculum_name FROM applications WHERE id = $id";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);

$pdf_path = $row['curriculum_file'];
$pdf_name = $row['curriculum_name'];

// Envia o arquivo para o navegador
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $pdf_name . '"');
readfile($pdf_path);

mysqli_close($con);
}
?>
