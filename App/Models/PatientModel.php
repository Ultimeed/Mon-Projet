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
            $this->tableName = 'patient';
            $this->idTable = 'id_patient';
        }

        public function findLogin($login,$password)
      {
        $statement = 'select * from '.$this->tableName.' where email_patient =? and pass_patient=?';

        $data = array(
          $login,$password
        );
        return $this->con->response($statement, true, $data);
        
      }

        public function create($email, $nom, $pass, $age, $sex)
        {
            $statement = 'insert into '.$this->tableName.' set email_patient=?, nom_patient=?, pass_patient=?, date_naiss=?, sexe=?';
            $datas = array (
                $email,
                $nom, 
                $pass,
                $age,
                $sex
            );

            return $this->con->request($statement, null, $datas);
        }
        
        public function update($id, $nom, $email)
        {
            $statement = 'update '.$this->tableName.' set nom_patient=?, email_patient=? where '.$this->idTable.'=?';
            $datas = array (
                $nom, 
                $email,
                $id
            );

            return $this->con->request($statement, $id, $datas);
        }

        public function find($id)
      {
        $statement = 'select * from '.$this->tableName.' where '.$this->idTable.'=? and statut_patient = 0';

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

      public function findll($id)
      {
        $statement = 'select * from '.$this->tableName.',rendez_vous,administrateur where '.$this->tableName.'.id_patient=rendez_vous.patient and '.$this->idTable.'=? and rendez_vous.medecin=administrateur.id_admin and statut_rdv = 0';
        $data = array(
          $id
        );
        return $this->con->response($statement, false,$data);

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
