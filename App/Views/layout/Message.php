<?php

    class Message
    {
        public function getMessage($msg)
        {
            // $type = $msg['type'];
            $str = 
                    strtoupper($msg);
            
                    echo '<script>alert("'.$str.'")</script>';
        }
    }






