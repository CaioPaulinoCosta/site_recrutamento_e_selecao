<?php 

    class Job {

        public $id;
        public $title;
        public $description;
        public $period;
        public $location;
        public $category;
        public $requirements;
        public $skills;
        public $responsibilities;
        public $contract;
        public $benefits;
        public $workload;
        public $image;
        public $date;
        public $time;
        public $admins_id;
        public $users_id;

        public function imageGenerateName() {
            return bin2hex(random_bytes(60)) . "jpg";
        }
    }

    interface jobsDAOInterface {

        public function buildJob($data);
        public function findAll();
        public function getLatestJobs();
        public function getJobsByCategory($category);
        public function getJobsByAdminId($id);
        public function findById($id);
        public function create(Job $jobs);
        public function update(Job $jobs);
        public function destroy($id);
    }