<?php
    require_once 'Connexion.php';

    class RdvModel
    {
        Private $con;
        private $tableName;
        private $idTable;


        public function __construct()
        {
            $this->con = new Connexion();
            $this->tableName = 'rendez_vous';
            $this->idTable = 'id_rdv';
        }

        public function create($date, $heure, $medecin,$patient)
        {
            $statement = 'insert into '.$this->tableName.' set date_rdv=?, heure_rdv=?, medecin=?, patient=?';
            $datas = array (
                $date, $heure, $medecin, $patient
            );

            return $this->con->request($statement, null, $datas);
        }
        
        public function update($id, $nom, $email)
        {
            $statement = 'update '.$this->tableName.' set set date_rdv=?, heure_rdv=?, medecin=?, where '.$this->idTable.'=?';
            $datas = array (
                $nom, 
                $email,
                $id
            );

            return $this->con->request($statement, $id, $datas);
        }

        public function find($id)
      {
        $statement = 'select * from '.$this->tableName.' where '.$this->idTable.'=? and statut_rdv = 0';

        $data = array(
          $id
        );

        return $this->con->response($statement, true, $data);
        

      }


      public function findAll()
      {
        $statement = 'select * from '.$this->tableName.',patient,administrateur where statut_rdv = 0';

        return $this->con->response($statement, false);

      }

      public function findaall()
      {
        $statement = 'select * from '.$this->tableName.',administrateur,patient where '.$this->tableName.'.patient=patient.id_patient and '.$this->tableName.'.medecin=administrateur.id_admin and statut_rdv = 0';
        
        return $this->con->response($statement, true);
      }

      public function delete($id)
      {
        $statement = 'update '.$this->tableName.' set statut_rdv = 1 where '.$this->idTable.'= ?';

        $data = array(
          $id
        );

        return $this->con->request($statement, $id, $data);
       
      }

      public function valider($id)
      {
        $statement = 'update '.$this->tableName.' set etat_rdv = "Confirmé" where '.$this->idTable.'= ?';
        $data = array(
          $id
        );
        return $this->con->request($statement, $id, $data);
      }

      public function rejeter($id)
      {
        $statement = 'update '.$this->tableName.' set etat_rdv = "Rejeté" where '.$this->idTable.'= ?';
        $data = array(
          $id
        );
        return $this->con->request($statement, $id, $data);
      }

    }
?>
