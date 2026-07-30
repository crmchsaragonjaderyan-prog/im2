<?php
class Patient {
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;

        }

        public function getAllPatients() {
            $query= "select * from patients";
            $stmt = $this->conn->query($query);
            $results = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $results;

            
        }
   public function addPatients($first, $last, $gender, $age, $email, $address) {
        $query = "INSERT INTO patients (first_name, last_name, gender, age, email, user_address) 
                  VALUES (:first_name, :last_name, :gender, :age, :email, :user_address)";

        $stmt = $this->conn->prepare($query);

        $res = $stmt->execute([
            ':first_name'   => $first,
            ':last_name'    => $last,
            ':gender'       => $gender,
            ':age'          => $age,
            ':email'        => $email,
            ':user_address' => $address
        ]);

        return $res;
    }

}

?>