<?php 

    class Saved_Job {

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
        public $jobs_id;
        public $users_id;

        public function imageGenerateName() {
            return bin2hex(random_bytes(60)) . "jpg";
        }
    }

    interface Saved_JobsDAOInterface {

        public function buildJob($data);
        public function getJobsByUserId($id);
        public function create(Saved_Job $savedJobs);
        public function findById($id);
        public function hasAlreadySaved($id, $userId);
        public function getJobsByCategory($category);
        public function destroy($id);
    }