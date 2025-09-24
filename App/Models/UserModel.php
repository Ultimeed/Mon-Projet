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

      public function findll($id)
      {
        $statement = 'select * from '.$this->tableName.',rendez_vous,patient where '.$this->tableName.'.id_admin=rendez_vous.medecin and rendez_vous.patient=patient.id_patient and '.$this->idTable.'=? and statut_rdv = 0';
        $data = array(
          $id
        );
        return $this->con->response($statement, true, $data);
      }

      public function findAll()
      {
        $statement = 'select * from '.$this->tableName.',specialite where '.$this->tableName.'.specialite=specialite.id_spec and statut_admin = 0';

        return $this->con->response($statement, false);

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

    }
?>
