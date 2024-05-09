<?php

require_once("models/Job.php");
require_once("models/Message.php");


class JobDAO implements jobsDAOInterface {

    private $conn;
    private $url;
    private $message;

    public function __construct(PDO $conn, $url) {
        $this->conn = $conn;
        $this->url = $url;
        $this->message = new Message($url);
    }

    public function buildJob($data) {
        $job = new Job();

        $job->id = $data["id"];
        $job->title = $data["title"];
        $job->description = $data["description"];
        $job->period = $data["period"];
        $job->location = $data["location"];
        $job->category = $data["category"];
        $job->requirements = $data["requirements"];
        $job->skills = $data["skills"];
        $job->responsibilities = $data["responsibilities"];
        $job->contract = $data["contract"];
        $job->benefits = $data["benefits"];
        $job->workload = $data["workload"];
        $job->image = $data["image"];
        $job->date = $data["date"];
        $job->time = $data["time"];
        $job->admins_id = $data["admins_id"];
        $job->users_id = $data["users_id"];

        return $job;
    }
    public function findAll() {

    }

    public function getLatestJobs() {
        $jobs = [];

        $stmt = $this->conn->query("SELECT * FROM jobs ORDER BY id DESC");

        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $jobsArray = $stmt->fetchAll();

            foreach($jobsArray as $job) {
                $jobs[] = $this->buildJob($job);
            }
        }
        return $jobs;
    }

    public function getJobsByCategory($category) {
        $jobs = [];

        $stmt = $this->conn->prepare("SELECT * FROM jobs
        WHERE category = :category
        ORDER BY id DESC");

        $stmt->bindParam(":category", $category);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $jobsArray = $stmt->fetchAll();

            foreach($jobsArray as $job) {
                $jobs[] = $this->buildJob($job);
            }
        }
        return $jobs;
    }
    public function getJobsByAdminId($id) {
        $jobs = [];
  
        $stmt = $this->conn->prepare("SELECT * FROM jobs WHERE admins_id = :admins_id");
  
        $stmt->bindParam(":admins_id", $id);
  
        $stmt->execute();
  
        if($stmt->rowCount() > 0) {
  
            $jobsArray = $stmt->fetchAll();
  
          foreach($jobsArray as $job) {
            $jobs[] = $this->buildJob($job);
          }
  
        }
        return $jobs;
    }
    public function findById($id) {

        $jobs = [];
  
        $stmt = $this->conn->prepare("SELECT * FROM jobs WHERE id = :id");
  
        $stmt->bindParam(":id", $id);
  
        $stmt->execute();
  
        if($stmt->rowCount() > 0) {
  
            $jobData = $stmt->fetch();
  
        $job = $this->buildJob($jobData);
  
        return $job;
  
        } else {
  
        return false;
  
        }

    }
    public function create(Job $jobs) {
        $stmt = $this->conn->prepare("INSERT INTO jobs (
            title, description, period, location, category, requirements, skills, responsibilities, contract, benefits, workload, image, date, time, admins_id
            ) VALUES (:title, :description, :period, :location, :category, :requirements, :skills, :responsibilities, :contract, :benefits, :workload, :image, :date, :time, :admins_id
            )");
    
            $stmt->bindParam(":title",  $jobs->title);
            $stmt->bindParam(":description",  $jobs->description);
            $stmt->bindParam(":period",  $jobs->period);
            $stmt->bindParam(":location",  $jobs->location);
            $stmt->bindParam(":category",  $jobs->category);
            $stmt->bindParam(":requirements",  $jobs->requirements);
            $stmt->bindParam(":skills",  $jobs->skills);
            $stmt->bindParam(":responsibilities",  $jobs->responsibilities);
            $stmt->bindParam(":contract",  $jobs->contract);
            $stmt->bindParam(":benefits",  $jobs->benefits);
            $stmt->bindParam(":workload",  $jobs->workload);
            $stmt->bindParam(":image",  $jobs->image);
            $stmt->bindParam(":date",  $jobs->date);
            $stmt->bindParam(":time",  $jobs->time);
            $stmt->bindParam(":admins_id",  $jobs->admins_id);
    
            $stmt->execute();
    
            $this->message->setMessage("Vaga adicionada com sucesso!", "success", "index.php");
    }
    

    public function update(Job $jobs) {
        $stmt = $this->conn->prepare("UPDATE jobs SET 
        title = :title,
        description = :description,
        period = :period,
        location = :location,
        category = :category,
        requirements = :requirements,
        skills = :skills,
        responsibilities = :responsibilities,
        contract = :contract,
        benefits = :benefits,
        workload = :workload,
        image = :image,
        date = :date,
        time = :time
        WHERE id = :id
      ");

            $stmt->bindParam(":title",  $jobs->title);
            $stmt->bindParam(":description",  $jobs->description);
            $stmt->bindParam(":period",  $jobs->period);
            $stmt->bindParam(":location",  $jobs->location);
            $stmt->bindParam(":category",  $jobs->category);
            $stmt->bindParam(":requirements",  $jobs->requirements);
            $stmt->bindParam(":skills",  $jobs->skills);
            $stmt->bindParam(":responsibilities",  $jobs->responsibilities);
            $stmt->bindParam(":contract",  $jobs->contract);
            $stmt->bindParam(":benefits",  $jobs->benefits);
            $stmt->bindParam(":workload",  $jobs->workload);
            $stmt->bindParam(":image",  $jobs->image);
            $stmt->bindParam(":date",  $jobs->date);
            $stmt->bindParam(":time",  $jobs->time);
            $stmt->bindParam(":id",  $jobs->id);

      $stmt->execute();

      $this->message->setMessage("Aula atualizada com sucesso!", "success", "my_jobs.php");
    }

    public function destroy($id) {
        try {
            // Iniciar uma transação
            $this->conn->beginTransaction();
    
            // Excluir registros da tabela saved_jobs relacionados ao job
            $stmtSavedJobs = $this->conn->prepare("DELETE FROM saved_jobs WHERE jobs_id = :id");
            $stmtSavedJobs->bindParam(":id", $id);
            $stmtSavedJobs->execute();
    
            // Excluir o job da tabela jobs
            $stmtJobs = $this->conn->prepare("DELETE FROM jobs WHERE id = :id");
            $stmtJobs->bindParam(":id", $id);
            $stmtJobs->execute();
    
            // Confirmar a transação se todas as operações foram bem-sucedidas
            $this->conn->commit();
    
            // Definir uma mensagem de sucesso
            $this->message->setMessage("Vaga removida com sucesso!", "success", "my_jobs.php");
        } catch (PDOException $e) {
            // Se ocorrer algum erro, reverter a transação e exibir uma mensagem de erro
            $this->conn->rollBack();
            $this->message->setMessage("Erro ao remover vaga: " . $e->getMessage(), "error");
        }
    }

}