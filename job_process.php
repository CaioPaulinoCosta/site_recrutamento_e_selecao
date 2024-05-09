<?php 

require_once("config/globals.php");
require_once("config/db.php");
require_once("models/Job.php");
require_once("models/Message.php");
require_once("dao/AdminDAO.php");
require_once("dao/JobDAO.php");

date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_TIME, 'pt_BR.utf8');

$message = new Message($BASE_URL);
$adminDao = new AdminDAO($conn, $BASE_URL);
$jobDao = new JobDAO($conn, $BASE_URL);

// Pega o tipo do formulario
$type = filter_input(INPUT_POST, "type");

// Resgata dados do usuario
$adminData = $adminDao->verifyToken();

if($type === "create") {

    // Recebe dados do input
    $title = filter_input(INPUT_POST, "title");
    $description = filter_input(INPUT_POST, "description");
    $period = filter_input(INPUT_POST, "period");
    $location = filter_input(INPUT_POST, "location");
    $category = filter_input(INPUT_POST, "category");
    $requirements = filter_input(INPUT_POST, "requirements");
    $skills = filter_input(INPUT_POST, "skills");
    $responsibilities = filter_input(INPUT_POST, "responsibilities");
    $contract = filter_input(INPUT_POST, "contract");
    $benefits = filter_input(INPUT_POST, "benefits");
    $workload = filter_input(INPUT_POST, "workload");

    $job = new Job();

setlocale(LC_ALL, 'pt_BR.utf8');

$dataAtual = new DateTime();

$idioma = 'pt_BR';

$dateFormatter = new IntlDateFormatter($idioma, IntlDateFormatter::LONG, IntlDateFormatter::NONE);

$dateFormatter->setPattern("d 'de' MMMM 'de' y");

$dataFormatada = $dateFormatter->format($dataAtual);

    $currentDate = $dataFormatada;
    $currentTime = date('H:i');

    // Valida dados minimos
    if(!empty($title)) {

    $job->title = $title;
    $job->description = $description;
    $job->period = $period;
    $job->location = $location;
    $job->category = $category;
    $job->requirements = $requirements;
    $job->skills = $skills;
    $job->responsibilities = $responsibilities;
    $job->contract = $contract;
    $job->requirements = $requirements;
    $job->benefits = $benefits;
    $job->workload = $workload;
    $job->date = $currentDate;
    $job->time = $currentTime;
    $job->admins_id = $adminData->id;

    // Upload de imagem do filme
    if(isset($_FILES["image"]) && !empty($_FILES["image"]["tmp_name"])) {

    $image = $_FILES["image"];
    $imageTypes = ["image/jpeg", "image/jpg", "image/png"];
    $jpgArray = ["image/jpeg", "image/jpg"];

    // Checa o tipo da imagem 
    if (in_array($image["type"], $imageTypes)) {
        if (in_array($image["type"], $jpgArray)) {
            $imageFile = imagecreatefromjpeg($image["tmp_name"]);
        } else {
            if (getimagesize($image["tmp_name"]) !== false) {
                $imageFile = imagecreatefrompng($image["tmp_name"]);
            } else {
                $message->setMessage("Arquivo PNG inválido!", "error", "index.php");
            }
        } 

        if ($imageFile) {
            $imageName = $job->imageGenerateName();
            imagejpeg($imageFile, "./imgs/jobs/" . $imageName, 100);
            $job->image = $imageName;
        }
    } else {
        $message->setMessage("Tipo inválido de imagem, insira png ou jpg!", "error", "index.php");
    }


    } 

    $jobDao->create($job);

    } else {

    $message->setMessage("Você precisa ao menos adicionar: Titulo, Descrição e Categoria!", "error", "back");

    }

} else if($type == "delete"){


    // Recebe os dados do formulario
    $id = filter_input(INPUT_POST, "id");

    $job = $jobDao->findById($id);

    if($job) {
    
    // Verificar se o filme e do usuario
    if ($job->admins_id === $adminData->id) {
    
    $jobDao->destroy($job->id);

    } else {
    $message->setMessage("Informações inválidas", "error", "index.php");
    }

    } else {

    $message->setMessage("Informações inválidas", "error", "index.php");

    }
    
}else if($type === "update") { 

    // Receber os dados dos inputs
    $title = filter_input(INPUT_POST, "title");
    $description = filter_input(INPUT_POST, "description");
    $period = filter_input(INPUT_POST, "period");
    $location = filter_input(INPUT_POST, "location");
    $category = filter_input(INPUT_POST, "category");
    $requirements = filter_input(INPUT_POST, "requirements");
    $skills = filter_input(INPUT_POST, "skills");
    $responsibilities = filter_input(INPUT_POST, "responsibilities");
    $contract = filter_input(INPUT_POST, "contract");
    $benefits = filter_input(INPUT_POST, "benefits");
    $workload = filter_input(INPUT_POST, "workload");
    $id = filter_input(INPUT_POST, "id");

    setlocale(LC_ALL, 'pt_BR.utf8');

$dataAtual = new DateTime();

$idioma = 'pt_BR';

$dateFormatter = new IntlDateFormatter($idioma, IntlDateFormatter::LONG, IntlDateFormatter::NONE);

$dateFormatter->setPattern("d 'de' MMMM 'de' y");

$dataFormatada = $dateFormatter->format($dataAtual);

    $currentDate = $dataFormatada;
    $currentTime = date('H:i');

    $jobData = $jobDao->findById($id);

    // Verifica se encontrou o filme
    if($jobData) {

      // Verificar se o filme é do usuário
      if($jobData->admins_id === $adminData->id) {

        // Validação mínima de dados
        if(!empty($title)) {

          // Edição do filme
          $jobData->title = $title;
          $jobData->description = $description;
          $jobData->period = $period;
          $jobData->location = $location;
          $jobData->category = $category;
          $jobData->requirements = $requirements;
          $jobData->skills = $skills;
          $jobData->responsibilities = $responsibilities;
          $jobData->contract = $contract;
          $jobData->requirements = $requirements;
          $jobData->benefits = $benefits;
          $jobData->workload = $workload;
          $jobData->date = $currentDate;
          $jobData->time = $currentTime;
          $jobData->admins_id = $adminData->id;

          $jobDao->update($jobData);

        } else {

          $message->setMessage("Você precisa editar ao menos o título", "error", "back");

        }

      } else {

        $message->setMessage("Informações inválidas!", "error", "index.php");

      }

    } else {

      $message->setMessage("Informações inválidas!", "error", "index.php");

    }
  
  } else {

    $message->setMessage("Informações inválidas!", "error", "index.php");

  }