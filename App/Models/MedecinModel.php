<?php
    require_once 'Connexion.php';

    class MedecinModel
    {
        Private $con;
        private $tableName;
        private $idTable;


        public function __construct()
        {
            $this->con = new Connexion();
            $this->tableName = 'medecin';
            $this->idTable = 'id_med';
        }

        public function create($nom, $email, $pass,$spec)
        {
            $statement = 'insert into '.$this->tableName.' set nom_med=?, spec_med=?, pass_med=?, email_med=?';
            $datas = array (
                $nom, 
                $email, 
                $pass,
                $spec
            );

            return $this->con->request($statement, null, $datas);
        }
        
        public function update($id, $nom, $email, $pass,$spec)
        {
            $statement = 'update '.$this->tableName.' set nom_med=?, spec_med=?, pass_med=?, email_med=? where '.$this->idTable.'=?';
            $datas = array (
                $nom, 
                $email, 
                $pass,
                $spec,
                $id
            );

            return $this->con->request($statement, $id, $datas);
        }

        public function find($id)
      {
        $statement = 'select * from '.$this->tableName.' where status_med = 0';

        $data = array(
          $id
        );

        return $this->con->response($statement, true, $data);
        

      }

      public function findAll()
      {
        $statement = 'select * from '.$this->tableName.' where status_med = 0';

        return $this->con->response($statement, false);

      }

      public function delete($id)
      {
        $statement = 'update '.$this->tableName.' set status_med = 1 where '.$this->idTable.'= ?';

        $data = array(
          $id
        );

        return $this->con->request($statement, $id, $data);
       
      }
    }
?>
