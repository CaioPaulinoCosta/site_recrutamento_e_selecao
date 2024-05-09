<?php

  class Application {

    public $id;
    public $candidate_name ;
    public $candidate_lastname;
    public $candidate_birthday;
    public $candidate_gender;
    public $candidate_phone;
    public $candidate_marial_status;
    public $candidate_rg;
    public $candidate_cpf;
    public $candidate_state;
    public $candidate_city;
    public $candidate_adress;
    public $experience1_company;
    public $experience1_role;
    public $experience1_status;
    public $experience1_start_month;
    public $experience1_start_year;
    public $experience1_end_month;
    public $experience1_end_year;
    public $experience1_description;
    public $experience2_company;
    public $experience2_role;
    public $experience2_status;
    public $experience2_start_month;
    public $experience2_start_year;
    public $experience2_end_month;
    public $experience2_end_year;
    public $experience2_description;
    public $experience3_company;
    public $experience3_role;
    public $experience3_status;
    public $experience3_start_month;
    public $experience3_start_year;
    public $experience3_end_month;
    public $experience3_end_year;
    public $experience3_description;
    public $curriculum_name;
    public $curriculum_type;
    public $curriculum_file;
    public $jobs_id;
    public $users_id;

  }

  interface ApplicationDAOInterface {

    public function buildApplication($data);
    public function create(Application $job);
    public function update(Application $job);
    public function getJobsApplications($id);
    public function hasAlreadyApplying($id, $userId);
    public function saveUserApplication($userId);
    public function getUserApplications($userId);
    
  }