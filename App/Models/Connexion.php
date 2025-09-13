<?php

    class Connexion
    {
        private $dns;
        private $user;
        private $password;
        private $pdo = null;

        function __construct()
        {
            $this->dns = 'mysql:host=localhost; dbname=teleconsultation';
            $this->user = 'root';
            $this->password = '';
        }

        public function connexion(){
            try {
                $this->pdo = new PDO($this->dns, $this->user, $this->password);

                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                return $this->pdo;

            } catch (Exception $e) {
                die('erreur '.$e->getMessage()).'<br>';
                die();
            }
        }

        public function request($statement, $state, $data = null)
        {
            $pdo = $this->connexion();

            $request = $pdo->prepare($statement);

            $result = false;

            if ($data == null) {
                $result = $request->execute();
            }
            else {
                $result = $request->execute($data);
            }

            $id = 0;

            if ($state == null) { //create
                if ($result == true) {
                    $id = $pdo->lastInsertId();
                }
            }
            else { //update
                if ($result == true) {
                    $id = $state;
                }
            }

            return $id;

        }

        public function response($statement, $one = true, $data = null)
        {
            $pdo =  $this->connexion();

            $request = $pdo->prepare($statement);

            if ($data == null) {
                $request->execute();
            }
            else{
                $request->execute($data);
            }

            $request->setFetchMode(PDO::FETCH_OBJ);

            if ($one == true) {
                return $request->fetch();
            }
            else{
                return $request->fetchAll();
            }

        }



    }





?>