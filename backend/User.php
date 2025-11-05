<?php 
    class User {
        private $id;
        private $username;
        private $email;
        private $solde;

        public function __construct($id, $username, $email, $solde) {
            $this->id = $id;
            $this->username = $username;
            $this->email = $email;
            $this->solde = $solde;

        }

        public function getId() {
            return $this->id;
        }

        public function getUsername() {
            return $this->username;
        }

        public function getEmail() {
            return $this->email;
        }

        public function getSolde() {
            return $this->solde;
        }

        public function getAllUser($conn){
            $sql = "SELECT id, username, email, solde FROM users";
            $result = mysqli_query($conn, $sql);
            $users = [];

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $users[] = new User($row['id'], $row['username'], $row['email'], $row['solde']);
                }
            }
            return $users;
        }
    }
?>