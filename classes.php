<?php

     class actions
     {
        private $name, $place, $date, $mysqli;

         /**
          * constructor.
          */
         public function __construct()
        {
            $this->mysqli = new mysqli(HOST, DB_USER, DB_PASS, DB_NAME);    
            $this->mysqli->set_charset("utf8");       
            if ($this->mysqli->connect_errno) {
                echo "Failed to connect to MySQL: (" . $this->mysqli->connect_errno . ") " . $this->mysqli->connect_error;
            }            
        }

        /*
         * destructor
         */
        public function __destruct()
        {
            mysqli_close($this->mysqli);
        }

        /**
         * Get code
         */
        public function getCode()
        {

            $sql = "SELECT * FROM codes WHERE used = 0 LIMIT 1";
            $result = $this->mysqli->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    return $row;
                }
            } else {
                echo "0 results";
            }
        }

        /**
         * Check mail
         */
        public function checkMail()
        {
            $mail = $this->mail = $_POST["mail"];

            $sql = "SELECT * FROM users WHERE mail = '$mail'";
            $result = $this->mysqli->query($sql);

            if ($result->num_rows > 0) {
                // while($row = $result->fetch_assoc()) {
                    return true;
                // }
            } else {
                return false;
            }
        }


        /**
         * change code status
         */
        public function changeStatus($id)
        {

            $sql = "UPDATE codes SET used = 1 WHERE id = $id;";
            $result = $this->mysqli->query($sql);
        }

        /**
        * Add user
        */
        public function addUser($code)
        {
            $this->mail = $_POST["mail"];
            $this->telephone = $_POST["telephone"];
            $this->name = $_POST["first-name"].' '.$_POST["surname"];
            $this->adress = $_POST["street"];
            $this->postcode = $_POST["zip-code"];
            $this->city = $_POST["city-register"];
            $this->birthday = $_POST["birthday"];

            if($_POST["terms"] == 'on') {
                $this->term_accept = 1;
            }

            if($_POST["terms2"] == 'on') {
                $this->term_everyday_program = 1;
            }

            if(!empty($_POST["terms3"])) {
                if($_POST["terms3"] == 'on') {
                    $this->term_mail = 1;
                }
            } else {
                $this->term_mail = 0;
            }

            if(!empty($_POST["terms4"])) {
                if($_POST["terms4"] == 'on') {
                    $this->term_phone = 1;
                }
            } else {
                $this->term_phone = 0;
            }
            
            $this->code = $code;
            $this->create_date = date('Y-m-d H:i:j');

            if(!empty($this->mail)) :

                if (!$this->mysqli->query("INSERT INTO users(id, mail, telephone, name_surname, adress, postcode, city, birthday, term_accept, term_everyday_program, term_mail, term_phone, code, create_date) VALUES (NULL, 
                                                                                                                                            '$this->mail', 
                                                                                                                                            '$this->telephone', 
                                                                                                                                            '$this->name', 
                                                                                                                                            '$this->adress', 
                                                                                                                                            '$this->postcode',  
                                                                                                                                            '$this->city',  
                                                                                                                                            '$this->birthday', 
                                                                                                                                            '$this->term_accept',
                                                                                                                                            '$this->term_everyday_program',
                                                                                                                                            '$this->term_mail',
                                                                                                                                            '$this->term_phone',
                                                                                                                                            '$this->code',
                                                                                                                                            '$this->create_date')")) {
                    echo "Table creation failed: (" . $this->mysqli->errno . ") " . $this->mysqli->error;
                } else {
                    //echo SUCCES;
                    $table = array();
                    $table = ['name' => $this->name, 'mail' => $this->mail];

                    return $table;
                }

            endif;

        }

        /**
         * Get users
         */
        public function getUsers()
        {

            $sql = "SELECT * FROM users";
            $result = $this->mysqli->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    return $row;
                }
            } else {
                echo "0 results";
            }
        }

        /**
         * export to csv
         */
        public function exportUsers()
        {            

            $sql = "SELECT * FROM users";
            $result = $this->mysqli->query($sql);
            
            $fp = fopen('users.csv', 'w');

            $rows = array();
            $head = array('id', 'mail', 'telephone', 'name_surname', 'adress', 'postcode', 'city', 'birthday', 'term_accept', 'term_everyday_program', 'term_mail', 'term_phone', 'code', 'create_date');

            array_push($rows, $head);

            while($row = $result->fetch_assoc()){
                array_push($rows, $row);
            }           
            
            foreach ($rows as $fields) {
                fprintf($fp, chr(0xEF).chr(0xBB).chr(0xBF));
                fputcsv($fp, $fields);

                // var_dump($fields);
                // echo '<br/><br/>';
            }

            return 1;
        }
     }