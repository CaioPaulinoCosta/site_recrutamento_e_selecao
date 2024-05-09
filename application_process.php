<?php

require_once("config/globals.php");
require_once("config/db.php");
require_once("models/Job.php");
require_once("models/Message.php");
require_once("models/Application.php");
require_once("dao/UserDAO.php");
require_once("dao/JobDAO.php");
require_once("dao/ApplicationDAO.php");

//Recebe o tipo do formulario

$message = new Message($BASE_URL);
$userDao = new UserDAO($conn, $BASE_URL);
$jobDao = new JobDAO($conn, $BASE_URL);
$applicationDao = new ApplicationDAO($conn, $BASE_URL);

// Recebe o tipo do formulario
$type = filter_input(INPUT_POST, "type");

// Resgata dados do usuario
$userData = $userDao->verifyToken();

if ($type === "create") {

    // Recebe dados do post
    $candidate_name = filter_input(INPUT_POST, "candidate_name");
    $candidate_lastname = filter_input(INPUT_POST, "candidate_lastname");
    $candidate_birthday = filter_input(INPUT_POST, "candidate_birthday");
    $candidate_gender = filter_input(INPUT_POST, "candidate_gender");
    $candidate_phone = filter_input(INPUT_POST, "candidate_phone");
    $candidate_marial_status  = filter_input(INPUT_POST, "candidate_marial_status");
    $candidate_rg = filter_input(INPUT_POST, "candidate_rg");
    $candidate_cpf = filter_input(INPUT_POST, "candidate_cpf");
    $candidate_state = filter_input(INPUT_POST, "candidate_state");
    $candidate_city = filter_input(INPUT_POST, "candidate_city");
    $candidate_adress = filter_input(INPUT_POST, "candidate_adress");
    $experience1_company = filter_input(INPUT_POST, "experience1_company");
    $experience1_role = filter_input(INPUT_POST, "experience1_role");
    $experience1_status = filter_input(INPUT_POST, "experience1_status");
    $experience1_start_month = filter_input(INPUT_POST, "experience1_start_month");
    $experience1_start_year = filter_input(INPUT_POST, "experience1_start_year");
    $experience1_end_month = filter_input(INPUT_POST, "experience1_end_month");
    $experience1_end_year = filter_input(INPUT_POST, "experience1_end_year");
    $experience1_description = filter_input(INPUT_POST, "experience1_description");
    $experience2_company = filter_input(INPUT_POST, "experience2_company");
    $experience2_role = filter_input(INPUT_POST, "experience2_role");
    $experience2_status = filter_input(INPUT_POST, "experience2_status");
    $experience2_start_month = filter_input(INPUT_POST, "experience2_start_month");
    $experience2_start_year = filter_input(INPUT_POST, "experience2_start_year");
    $experience2_end_month = filter_input(INPUT_POST, "experience2_end_month");
    $experience2_end_year = filter_input(INPUT_POST, "experience2_end_year");
    $experience2_description = filter_input(INPUT_POST, "experience2_description");
    $experience3_company = filter_input(INPUT_POST, "experience3_company");
    $experience3_role = filter_input(INPUT_POST, "experience3_role");
    $experience3_status = filter_input(INPUT_POST, "experience3_status");
    $experience3_start_month = filter_input(INPUT_POST, "experience3_start_month");
    $experience3_start_year = filter_input(INPUT_POST, "experience3_start_year");
    $experience3_end_month = filter_input(INPUT_POST, "experience3_end_month");
    $experience3_end_year = filter_input(INPUT_POST, "experience3_end_year");
    $experience3_description = filter_input(INPUT_POST, "experience3_description");
    $jobs_id = filter_input(INPUT_POST, "jobs_id");
    $users_id = $userData->id;

    $jobObject = new Application();

    $jobData = $jobDao->findById($jobs_id);
    
    // Valida se o filme existe
    if ($jobData) {
        
        // Verificar dados minimos
        if (!empty($candidate_name) && !empty($candidate_lastname) && !empty($jobs_id)) {

            $jobObject->candidate_name = $candidate_name;
            $jobObject->candidate_lastname = $candidate_lastname;
            $jobObject->candidate_birthday = $candidate_birthday;
            $jobObject->candidate_gender = $candidate_gender;
            $jobObject->candidate_phone = $candidate_phone;
            $jobObject->candidate_marial_status = $candidate_marial_status;
            $jobObject->candidate_rg = $candidate_rg;
            $jobObject->candidate_cpf = $candidate_cpf;
            $jobObject->candidate_state = $candidate_state;
            $jobObject->candidate_city = $candidate_city;
            $jobObject->candidate_adress = $candidate_adress;
            $jobObject->experience1_company = $experience1_company;
            $jobObject->experience1_role = $experience1_role;
            $jobObject->experience1_status = $experience1_status;
            $jobObject->experience1_start_month = $experience1_start_month;
            $jobObject->experience1_start_year = $experience1_start_year;
            $jobObject->experience1_end_month = $experience1_end_month;
            $jobObject->experience1_end_year = $experience1_end_year;
            $jobObject->experience1_description = $experience1_description;
            $jobObject->experience2_company = $experience2_company;
            $jobObject->experience2_role = $experience2_role;
            $jobObject->experience2_status = $experience2_status;
            $jobObject->experience2_start_month = $experience2_start_month;
            $jobObject->experience2_start_year = $experience2_start_year;
            $jobObject->experience2_end_month = $experience2_end_month;
            $jobObject->experience2_end_year = $experience2_end_year;
            $jobObject->experience2_description = $experience2_description;
            $jobObject->experience3_company = $experience3_company;
            $jobObject->experience3_role = $experience3_role;
            $jobObject->experience3_status = $experience3_status;
            $jobObject->experience3_start_month = $experience3_start_month;
            $jobObject->experience3_start_year = $experience3_start_year;
            $jobObject->experience3_end_month = $experience3_end_month;
            $jobObject->experience3_end_year  = $experience3_end_year ;
            $jobObject->experience3_description  = $experience3_description;
            $jobObject->jobs_id  = $jobs_id ;
            $jobObject->users_id = $users_id;

            $pdf_file = $_FILES["pet_vaccination_history_file"];

            if(isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
                $pdf_name = $_FILES['pdf_file']['name']; // Nome do arquivo
                $pdf_tmp_name = $_FILES['pdf_file']['tmp_name']; // Nome temporário do arquivo
                $pdf_type = $_FILES['pdf_file']['type']; // Tipo do arquivo
            
                // Move o arquivo para o local desejado
                $destination = 'arquivos/' . $pdf_name;
                move_uploaded_file($pdf_tmp_name, $destination);

                $jobObject->curriculum_name = $pdf_name;
                $jobObject->curriculum_type  = $pdf_type;
                $jobObject->curriculum_file  = $destination;
            }


            $applicationDao->create($jobObject);
        } 
        
        else {
            $message->setMessage("Você precisa ", "error", "back");
        }
    } else {

        $message->setMessage("Informações inválidas!", "error", "index.php  ");
    }
} else {

    $message->setMessage("Informações inválidas!", "error", "index.php  ");
}
