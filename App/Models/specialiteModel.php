<?php
    require_once 'Connexion.php';

    class SpecialiteModel
    {
        Private $con;
        private $tableName;
        private $idTable;


        public function __construct()
        {
            $this->con = new Connexion();
            $this->tableName = 'specialite';
            $this->idTable = 'id_spec';
        }

        public function create($nom)
        {
            $statement = 'insert into '.$this->tableName.' set nom_spec=?';
            $datas = array (
                $nom, 
            );

            return $this->con->request($statement, null, $datas);
        }
        
        public function update($id, $nom)
        {
            $statement = 'update '.$this->tableName.' set nom_spec=? where '.$this->idTable.'=?';
            $datas = array (
                $nom, 
                $id
            );

            return $this->con->request($statement, $id, $datas);
        }

        public function find($id)
      {
        $statement = 'select * from '.$this->tableName.' where '.$this->idTable.'=? and status_spec = 0';

        $data = array(
          $id
        );

        return $this->con->response($statement, true, $data);
        

      }

      public function findAll()
      {
        $statement = 'select * from '.$this->tableName.' where status_spec = 0';

        return $this->con->response($statement, false);

      }

      public function delete($id)
      {
        $statement = 'update '.$this->tableName.' set status_spec = 1 where '.$this->idTable.'= ?';

        $data = array(
          $id
        );

        return $this->con->request($statement, $id, $data);
       
      }
    }
?>
