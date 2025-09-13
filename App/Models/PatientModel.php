<?php
    require_once 'Connexion.php';

    class PatientModel
    {
        Private $con;
        private $tableName;
        private $idTable;


        public function __construct()
        {
            $this->con = new Connexion();
            $this->tableName = 'administrateur';
            $this->idTable = 'id_admin';
        }

        public function create($nom, $email, $pass,$role)
        {
            $statement = 'insert into '.$this->tableName.' set login=?, nom=?, password=?, role=?';
            $datas = array (
                $email,
                $nom, 
                $pass,
                $role
            );

            return $this->con->request($statement, null, $datas);
        }
        
        public function update($id, $nom, $email, $pass,$dossier)
        {
            $statement = 'update '.$this->tableName.' set nom_patient=?, dossier_patient=?, pass_patient=?, email_patient=? where '.$this->idTable.'=?';
            $datas = array (
                $nom, 
                $email, 
                $pass,
                $id
            );

            return $this->con->request($statement, $id, $datas);
        }

        public function find($id)
      {
        $statement = 'select * from '.$this->tableName.' where statut_patient = 0';

        $data = array(
          $id
        );

        return $this->con->response($statement, true, $data);
        

      }

      public function findAll()
      {
        $statement = 'select * from '.$this->tableName.' where statut_patient = 0';

        return $this->con->response($statement, false);

      }

      public function delete($id)
      {
        $statement = 'update '.$this->tableName.' set statut_patient = 1 where '.$this->idTable.'= ?';

        $data = array(
          $id
        );

        return $this->con->request($statement, $id, $data);
       
      }
    }
?>
