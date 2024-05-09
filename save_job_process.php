<?php 

require_once("config/globals.php");
require_once("config/db.php");
require_once("models/Saved_Job.php");
require_once("models/Message.php");
require_once("dao/UserDAO.php");
require_once("dao/Saved_JobDAO.php");

date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_TIME, 'pt_BR.utf8');

$message = new Message($BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);
$savedJobsDao = new Saved_JobDAO($conn, $BASE_URL);

// Pega o tipo do formulario
$type = filter_input(INPUT_POST, "type");

// Resgata dados do usuario
$userData = $userDao->verifyToken();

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
    $date = filter_input(INPUT_POST, "date");
    $time = filter_input(INPUT_POST, "time");
    $jobs_id = filter_input(INPUT_POST, "jobs_id");

    $savedJob = new Saved_Job();

    $savedJob->title = $title;
    $savedJob->description = $description;
    $savedJob->period = $period;
    $savedJob->location = $location;
    $savedJob->category = $category;
    $savedJob->requirements = $requirements;
    $savedJob->skills = $skills;
    $savedJob->responsibilities = $responsibilities;
    $savedJob->contract = $contract;
    $savedJob->requirements = $requirements;
    $savedJob->benefits = $benefits;
    $savedJob->workload = $workload;
    $savedJob->date = $date;
    $savedJob->time = $time;
    $savedJob->users_id = $userData->id;
    $savedJob->jobs_id = $jobs_id;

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

    $savedJobsDao->create($savedJob);


} else if($type == "delete"){


    // Recebe os dados do formulario
    $id = filter_input(INPUT_POST, "id");

    $savedJob = $savedJobsDao->findById($id);

    if($savedJob) {
    
    if ($savedJob->users_id === $userData->id) {
    
        $savedJobsDao->destroy($savedJob->id);

    } else {
    $message->setMessage("Informações inválidas", "error", "index.php");
    }

    } else {

    $message->setMessage("Informações inválidas", "error", "index.php");

    }
    
}  else {

    $message->setMessage("Informações inválidas", "error", "index.php");

}