<?php
    require_once 'Connexion.php';

    class UserModel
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

        public function create($login, $nom, $pass, $specialite, $role)
        {
            $statement = 'insert into '.$this->tableName.' set login=?, nom=?, password=?, specialite=?,role=?';
            $datas = array (
                $login,
                $nom, 
                $pass,
                $specialite,
                $role
               
            );

            return $this->con->request($statement, null, $datas);
        }
        
        public function update($id, $login, $nom, $pass, $specialite, $role)
        {
            $statement = 'update '.$this->tableName.' set login=?, nom=?, password=?, specialite=?,role=? where '.$this->idTable.'=?';
            $datas = array (
              $login,
              $nom, 
              $pass,
              $specialite,
              $role,
              $id
            );

            return $this->con->request($statement, $id, $datas);
        }



      public function delete($id)
      {
        $statement = 'update '.$this->tableName.' set statut_admin = 1 where '.$this->idTable.'= ?';

        $data = array(
          $id
        );

        return $this->con->request($statement, $id, $data);
       
      }


      public function findLogin($login,$password)
      {
        $statement = 'select * from '.$this->tableName.' where login =? and password=?';

        $data = array(
          $login,$password
        );
        return $this->con->response($statement, true, $data);
        
      }

      public function findAll()
      {
        $statement = 'select * from '.$this->tableName.',specialite where '.$this->tableName.'.specialite=specialite.id_spec and statut_admin = 0';
       
        return $this->con->response($statement, true);
      }

      public function findell($id)
      {
        $statement = 'select * from '.$this->tableName.',patient,rendez_vous where '.$this->tableName.'.id_admin=rendez_vous.medecin and patient.id_patient=rendez_vous.patient and '.$this->idTable.'=? and statut_rdv = 0';
        $data = array(
          $id
        );
        return $this->con->response($statement, false, $data);

      }
      public function find($id)
      {
        $statement = 'select * from '.$this->tableName.',specialite where '.$this->tableName.'.specialite = specialite.id_spec AND '.$this->idTable.'=? and statut_admin = 0';

        $data = array(
          $id
        );

        return $this->con->response($statement, true, $data);
        

      }

      
      public function med()
      {
        $statement = 'SELECT * FROM ' . $this->tableName . ',specialite WHERE '.$this->tableName.'.specialite = specialite.id_spec AND statut_admin = 0';
        return $this->con->response($statement, false);
      }

      public function rendecon()
      {
        $statement = 'select * from '.$this->tableName.',patient,rendez_vous where '.$this->tableName.'.id_admin=rendez_vous.medecin and patient.id_patient=rendez_vous.patient and etat_rdv=Confirmé and statut_rdv = 0';
        return $this->con->response($statement, false);
      }

      public function renderej()
      {
        $statement = 'select * from '.$this->tableName.',patient,rendez_vous where '.$this->tableName.'.id_admin=rendez_vous.medecin and patient.id_patient=rendez_vous.patient and etat_rdv=Rejeté and statut_rdv = 0';
        return $this->con->response($statement, false);
      }

    }
?>
