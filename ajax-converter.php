<?php 
//session_start();
//include "config.php";
//CLASSE CLIENTE - PDO CRUD MYSQL
//Include libs private functions
//require_once './libs/farquivos.php';

//$_SESSION['path_documentos_registro'] = "../../register/cadastrantes/";
/* if (isset($_SESSION['path_documentos_registro'])) {
    $path_registro = '/'.$_SESSION['path_documentos_registro'];
} */
$path_source = '/files_source/';
$path_output = '/output/';

if ( !empty($_POST) && $_SERVER["REQUEST_METHOD"] === 'POST' && !empty($_POST['action']) && $_POST['action'] === 'converter' ) {

    //if ($_POST['nome_arquivo'] == '' || $_POST['nome_arquivo'] == '' || $_POST['nome_arquivo'] == '')
    //action=converter&source_type=pdf&output_type=jpg&nome_arquivo=999-KAROLINE%20ALMEIDA%20SATO.pdf

    $path = new SplFileInfo(__DIR__);
    $rootDir = $path->getRealPath();

    $arquivo = $_POST['nome_arquivo'];
    $nome_arquivo = explode(".",$arquivo);
    $source_type = $_POST['source_type'];
    $output_type = $_POST['output_type'];

    $source_file = $rootDir . $path_source . $_POST['nome_arquivo'];
    $output_file = $rootDir . $path_output . $nome_arquivo[0] .'.'. $output_type;
    
    $image = new imagick();
    $image->setResolution(80, 80);
    
    //'C:\xampp\htdocs\convert\examples\foto.pdf'
    $image->readImage($source_file);
    
    $image->setImageCompressionQuality(50);
    
    $image->setImageFormat($output_type);
    
    // 'C:\xampp\htdocs\convert\examples\high_quality.jpg'
    //$image->writeImages($pdf_file, false);

   
    if ($image->writeImages($output_file, false)) {
        echo 'sucesso';
    }
    else {
        echo 'erro: ' . $path_arquivo;
    }
}
else {
    echo 'Selecione para qual tipo de arquivo irá converter!';
}
 

exit;
