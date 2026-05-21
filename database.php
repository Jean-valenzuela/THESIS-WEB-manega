<?php
$host = 'localhost';
$dbname = 'dmac_shipping';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}
?>

<?php

class database{

    function opencon() : PDO{
        return new PDO(
    dsn: 'mysql:host=localhost;
        dbname=dmac_shipping',
        username:'root', //default
        password:''); //default
    }

        function insertbooking($client_id, $address, $region, $province, $city, $landmark, $zipcode){
        $con = $this->opencon();
        
        try{
            $con->beginTransaction();
            $stmt = $con->prepare('INSERT INTO booking (client_id, address, region, province, city, landmark, zipcode) VALUES (?,?,?,?,?,?,?)');
            $stmt->execute([$client_id, $address, $region, $province, $city, $landmark, $zipcode]);
            $booking_id = $con->lastInsertId();
            $con->commit();
            return $booking_id;

    }catch(PDOException $e){
        if($con->inTransaction()){
            $con->rollBack();
        }
        throw $e;
    }

    }


      function active_orders(){
        $con = $this->opencon();
        return $con->query("SELECT

	COUNT(booking.booking_status) AS active_orders
    
    FROM booking
    
     WHERE booking.booking_status = 'processing'")->fetchAll();
    }


}

?>