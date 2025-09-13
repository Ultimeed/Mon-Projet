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

      public function findLogin($login,$password)
      {
        $statement = 'select * from '.$this->tableName.' where login =? and password=?';

        $data = array(
          $login,$password
        );
        return $this->con->response($statement, true, $data);
        
      }


    }
?>
