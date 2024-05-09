<?php

require_once("models/Application.php");
require_once("models/Message.php");
require_once("dao/UserDAO.php");
require_once("models/User.php");

class ApplicationDao implements ApplicationDAOInterface
{

    private $conn;
    private $url;
    private $message;

    public function __construct(PDO $conn, $url)
    {
        $this->conn = $conn;
        $this->url = $url;
        $this->message = new Message($url);
    }

    public function buildApplication($data)
    {
        $applicationObject = new Application();

        $applicationObject->id = $data["id"];
        $applicationObject->candidate_name  = $data["candidate_name"];
        $applicationObject->candidate_lastname = $data["candidate_lastname"];
        $applicationObject->candidate_birthday = $data["candidate_birthday"];
        $applicationObject->candidate_gender = $data["candidate_gender"];
        $applicationObject->candidate_phone = $data["candidate_phone"];
        $applicationObject->candidate_marial_status = $data["candidate_marial_status"];
        $applicationObject->candidate_rg = $data["candidate_rg"];
        $applicationObject->candidate_cpf = $data["candidate_cpf"];
        $applicationObject->candidate_state = $data["candidate_state"];
        $applicationObject->candidate_city = $data["candidate_city"];
        $applicationObject->candidate_adress = $data["candidate_adress"];
        $applicationObject->experience1_company = $data["experience1_company"];
        $applicationObject->experience1_role = $data["experience1_role"];
        $applicationObject->experience1_status = $data["experience1_status"];
        $applicationObject->experience1_start_month = $data["experience1_start_month"];
        $applicationObject->experience1_start_year = $data["experience1_start_year"];
        $applicationObject->experience1_end_month = $data["experience1_end_month"];
        $applicationObject->experience1_end_year = $data["experience1_end_year"];
        $applicationObject->experience1_description = $data["experience1_description"];
        $applicationObject->experience2_company = $data["experience2_company"];
        $applicationObject->experience2_role = $data["experience2_role"];
        $applicationObject->experience2_status = $data["experience2_status"];
        $applicationObject->experience2_start_month = $data["experience2_start_month"];
        $applicationObject->experience2_start_year = $data["experience2_start_year"];
        $applicationObject->experience2_end_month = $data["experience2_end_month"];
        $applicationObject->experience2_end_year = $data["experience2_end_year"];
        $applicationObject->experience2_description = $data["experience2_description"];
        $applicationObject->experience3_company = $data["experience3_company"];
        $applicationObject->experience3_role = $data["experience3_role"];
        $applicationObject->experience3_status = $data["experience3_status"];
        $applicationObject->experience3_start_month = $data["experience3_start_month"];
        $applicationObject->experience3_start_year = $data["experience3_start_year"];
        $applicationObject->experience3_end_month = $data["experience3_end_month"];
        $applicationObject->experience3_end_year = $data["experience3_end_year"];
        $applicationObject->experience3_description = $data["experience3_description"];
        $applicationObject->curriculum_name = $data["curriculum_name"];
        $applicationObject->curriculum_type  = $data["curriculum_type"];
        $applicationObject->curriculum_file  = $data["curriculum_file"];
        $applicationObject->jobs_id  = $data["jobs_id"];
        $applicationObject->users_id = $data["users_id"];


        return $applicationObject;
    }
    public function create(Application $job)
    {

        $stmt = $this->conn->prepare("INSERT INTO applications (
           candidate_name,candidate_lastname,candidate_birthday,candidate_gender,candidate_phone,candidate_marial_status,candidate_rg,candidate_cpf,candidate_state,candidate_city,candidate_adress, 	experience1_company,experience1_role,experience1_status,experience1_start_month,experience1_start_year,experience1_end_month,experience1_end_year,experience1_description, 	experience2_company,experience2_role,experience2_status,experience2_start_month,experience2_start_year,experience2_end_month,experience2_end_year,experience2_description, 	experience3_company,experience3_role,experience3_status,experience3_start_month,experience3_start_year,experience3_end_month,experience3_end_year,experience3_description, curriculum_name,curriculum_type, curriculum_file, jobs_id,users_id
            ) VALUES (:candidate_name, :candidate_lastname, :candidate_birthday, :candidate_gender, :candidate_phone,:candidate_marial_status, :candidate_rg, :candidate_cpf, :candidate_state, :candidate_city,:candidate_adress, :experience1_company, :experience1_role, :experience1_status, :experience1_start_month, :experience1_start_year, :experience1_end_month,:experience1_end_year, :experience1_description, 	:experience2_company, :experience2_role,:experience2_status, :experience2_start_month, :experience2_start_year,:experience2_end_month, :experience2_end_year, :experience2_description, 	:experience3_company, :experience3_role, :experience3_status, :experience3_start_month,:experience3_start_year, :experience3_end_month, :experience3_end_year, :experience3_description, :curriculum_name, :curriculum_type, :curriculum_file, :jobs_id, :users_id
            )");

        $stmt->bindParam(":candidate_name", $job->candidate_name);
        $stmt->bindParam(":candidate_lastname", $job->candidate_lastname);
        $stmt->bindParam(":candidate_birthday", $job->candidate_birthday);
        $stmt->bindParam(":candidate_gender", $job->candidate_birthday);
        $stmt->bindParam(":candidate_phone", $job->candidate_phone);
        $stmt->bindParam(":candidate_marial_status", $job->candidate_marial_status);
        $stmt->bindParam(":candidate_rg", $job->candidate_rg);
        $stmt->bindParam(":candidate_cpf", $job->candidate_cpf);
        $stmt->bindParam(":candidate_state", $job->candidate_state);
        $stmt->bindParam(":candidate_city", $job->candidate_city);
        $stmt->bindParam(":candidate_adress", $job->candidate_adress);
        $stmt->bindParam(":experience1_company", $job->experience1_company);
        $stmt->bindParam(":experience1_role", $job->experience1_role);
        $stmt->bindParam(":experience1_status", $job->experience1_status);
        $stmt->bindParam(":experience1_start_month", $job->experience1_start_month);
        $stmt->bindParam(":experience1_start_year", $job->experience1_start_year);
        $stmt->bindParam(":experience1_end_month", $job->experience1_end_month);
        $stmt->bindParam(":experience1_end_year", $job->experience1_end_year);
        $stmt->bindParam(":experience1_description", $job->experience1_description);
        $stmt->bindParam(":experience2_company", $job->experience2_company);
        $stmt->bindParam(":experience2_role", $job->experience2_role);
        $stmt->bindParam(":experience2_status", $job->experience2_status);
        $stmt->bindParam(":experience2_start_month", $job->experience2_start_month);
        $stmt->bindParam(":experience2_start_year", $job->experience2_start_year);
        $stmt->bindParam(":experience2_end_month", $job->experience2_end_month);
        $stmt->bindParam(":experience2_end_year", $job->experience2_end_year);
        $stmt->bindParam(":experience2_description", $job->experience2_description);
        $stmt->bindParam(":experience3_company", $job->experience3_company);
        $stmt->bindParam(":experience3_role", $job->experience3_role);
        $stmt->bindParam(":experience3_status", $job->experience3_status);
        $stmt->bindParam(":experience3_start_month", $job->experience3_start_month);
        $stmt->bindParam(":experience3_start_year", $job->experience3_start_year);
        $stmt->bindParam(":experience3_end_month", $job->experience3_end_month);
        $stmt->bindParam(":experience3_end_year", $job->experience3_end_year);
        $stmt->bindParam(":experience3_description", $job->experience3_description);
        $stmt->bindParam(":curriculum_name", $job->curriculum_name);
        $stmt->bindParam(":curriculum_type", $job->curriculum_type);
        $stmt->bindParam(":curriculum_file", $job->curriculum_file);
        $stmt->bindParam(":jobs_id", $job->jobs_id);
        $stmt->bindParam(":users_id", $job->users_id);

        $stmt->execute();

        // Mensagem de sucesso por adicionar um filme/ redireciona para o perfil o home
        $this->message->setMessage("Curriculo enviado com sucesso!", "success", "index.php");
    }
    public function getJobsApplications($id)
    {

        $applications = [];

        $stmt = $this->conn->prepare("SELECT * FROM applications WHERE jobs_id = :jobs_id");

        $stmt->bindParam(":jobs_id", $id);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $applicationsData = $stmt->fetchAll();

            $userDao = new UserDAO($this->conn, $this->url);

            foreach ($applicationsData as $application) {
                $applicationObject =  $this->buildApplication($application);

                // Chama dados do usuario
                $user = $userDao->findById($applicationObject->users_id);

                $applicationObject->user = $user;

                $applications[] = $applicationObject;
            }
        }
        return $applications;
    }
    public function hasAlreadyApplying($id, $userId)
    {

        $stmt = $this->conn->prepare("SELECT * FROM applications WHERE jobs_id = :jobs_id AND users_id = :users_id");

        $stmt->bindParam(":jobs_id", $id);
        $stmt->bindParam(":users_id", $userId);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function saveUserApplication($userId)
    {
        $stmt = $this->conn->prepare("SELECT * FROM applications WHERE users_id = :users_id ORDER BY id DESC LIMIT 1");

        $stmt->bindParam(":users_id", $userId);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function getUserApplications($userId)
    {

        $applications = [];

        $stmt = $this->conn->prepare("SELECT * FROM applications WHERE users_id = :users_id ORDER BY id DESC LIMIT 1");

        $stmt->bindParam(":users_id", $userId);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $applicationsData = $stmt->fetchAll();

            $userDao = new UserDAO($this->conn, $this->url);

            foreach ($applicationsData as $application) {
                $applicationObject =  $this->buildApplication($application);

                // Chama dados do usuario
                $user = $userDao->findById($applicationObject->users_id);

                $applicationObject->user = $user;

                $applications[] = $applicationObject;
            }
        }
        return $applications;
    }

    public function update(Application $job){
    }
}
