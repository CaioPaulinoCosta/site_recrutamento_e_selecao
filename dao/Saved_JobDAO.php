<?php

require_once("models/Saved_Job.php");
require_once("models/Message.php");


class Saved_JobDAO implements Saved_JobsDAOInterface {

    private $conn;
    private $url;
    private $message;

    public function __construct(PDO $conn, $url) {
        $this->conn = $conn;
        $this->url = $url;
        $this->message = new Message($url);
    }

    public function buildJob($data) {
        $savedJob = new Saved_Job();

        $savedJob->id = $data["id"];
        $savedJob->title = $data["title"];
        $savedJob->description = $data["description"];
        $savedJob->period = $data["period"];
        $savedJob->location = $data["location"];
        $savedJob->category = $data["category"];
        $savedJob->requirements = $data["requirements"];
        $savedJob->skills = $data["skills"];
        $savedJob->responsibilities = $data["responsibilities"];
        $savedJob->contract = $data["contract"];
        $savedJob->benefits = $data["benefits"];
        $savedJob->workload = $data["workload"];
        $savedJob->image = $data["image"];
        $savedJob->date = $data["date"];
        $savedJob->time = $data["time"];
        $savedJob->users_id = $data["users_id"];
        $savedJob->jobs_id = $data["jobs_id"];

        return $savedJob;
    }

    public function getJobsByUserId($id) {
        $savedJob = [];
  
        $stmt = $this->conn->prepare("SELECT * FROM saved_jobs WHERE users_id = :users_id");
  
        $stmt->bindParam(":users_id", $id);
  
        $stmt->execute();
  
        if($stmt->rowCount() > 0) {
  
            $savedJobArray = $stmt->fetchAll();
  
          foreach($savedJobArray as $job) {
            $savedJob[] = $this->buildJob($job);
          }
  
        }
        return $savedJob;
    }

    public function create(Saved_Job $savedJob) {
        $stmt = $this->conn->prepare("INSERT INTO saved_jobs (
            title, description, period, location, category, requirements, skills, responsibilities, contract, benefits, workload, image, date, time, users_id, jobs_id
            ) VALUES (:title, :description, :period, :location, :category, :requirements, :skills, :responsibilities, :contract, :benefits, :workload, :image, :date, :time, :users_id, :jobs_id
            )");
    
            $stmt->bindParam(":title",  $savedJob->title);
            $stmt->bindParam(":description",  $savedJob->description);
            $stmt->bindParam(":period",  $savedJob->period);
            $stmt->bindParam(":location",  $savedJob->location);
            $stmt->bindParam(":category",  $savedJob->category);
            $stmt->bindParam(":requirements",  $savedJob->requirements);
            $stmt->bindParam(":skills",  $savedJob->skills);
            $stmt->bindParam(":responsibilities",  $savedJob->responsibilities);
            $stmt->bindParam(":contract",  $savedJob->contract);
            $stmt->bindParam(":benefits",  $savedJob->benefits);
            $stmt->bindParam(":workload",  $savedJob->workload);
            $stmt->bindParam(":image",  $savedJob->image);
            $stmt->bindParam(":date",  $savedJob->date);
            $stmt->bindParam(":time",  $savedJob->time);
            $stmt->bindParam(":users_id",  $savedJob->users_id);
            $stmt->bindParam(":jobs_id",  $savedJob->jobs_id);
    
            $stmt->execute();
    
            $this->message->setMessage("Vaga salva com sucesso!", "success", "jobs.php");
    }
    

    public function destroy($id) {
        $stmt = $this->conn->prepare("DELETE FROM saved_jobs WHERE id = :id");

        $stmt->bindParam("id", $id);
    
        $stmt->execute();
    
        $this->message->setMessage("Vaga removida dos favoritos com sucesso!", "success", "profile.php");
    }

    public function findById($id) {

        $jobs = [];
  
        $stmt = $this->conn->prepare("SELECT * FROM saved_jobs WHERE id = :id");
  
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

    public function hasAlreadySaved($id, $userId) {

        $stmt = $this->conn->prepare("SELECT * FROM saved_jobs WHERE jobs_id = :jobs_id AND users_id = :users_id");

        $stmt->bindParam(":jobs_id", $id);
        $stmt->bindParam(":users_id", $userId);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function getJobsByCategory($category) {
        $jobs = [];

        $stmt = $this->conn->prepare("SELECT * FROM saved_jobs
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

}