<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include "db.php"; // your DB connection

$method = $_SERVER['REQUEST_METHOD'];

// Get input data (for POST and DELETE)
$data = json_decode(file_get_contents("php://input"), true);

switch ($method) {

    // ================= SELECT =================
    case 'GET':
        $sql = "SELECT `Id`, `Date`, `Category`, `Amount`, `method`, `recurring` FROM `income` ";
        $result = $conn->query($sql);
        $records = [];
        while($row = $result->fetch_assoc()){
            $records[] = $row;
        }
        echo json_encode($records);
        break;

    // ================= INSERT / UPDATE =================
    case 'POST':
        if(isset($data['Id'])) {
            // UPDATE existing record
            $Id = $data['Id'];
            $Date = $conn->real_escape_string($data['Date']);
            $Category = $conn->real_escape_string($data['Category']);
            $Amount = $conn->real_escape_string($data['Amount']);
            $method = $conn->real_escape_string($data['method']);
            $recurring = $data['recurring'];

            $sql = "UPDATE `income` 
                    SET `Date`='$Date', `Category`='$Category', `Amount`='$Amount', `method`='$method', `recurring`='$recurring' 
                    WHERE `Id`=$Id";

            if($conn->query($sql)){
                echo json_encode(["status"=>"success","message"=>"Record updated successfully"]);
            } else {
                echo json_encode(["status"=>"error","message"=>$conn->error]);
            }
        } else {
            // INSERT new record
            $Date = $conn->real_escape_string($data['Date']);
            $Category = $conn->real_escape_string($data['Category']);
            $Amount = $conn->real_escape_string($data['Amount']);
            $method = $conn->real_escape_string($data['method']);
            $recurring = $data['recurring'];

            $sql = "INSERT INTO `income` (`Date`, `Category`, `Amount`, `method`, `recurring`) 
                    VALUES ('$Date','$Category','$Amount','$method','$recurring')";

            if($conn->query($sql)){
                $newId = $conn->insert_id;
                echo json_encode([
                    "status"=>"success",
                    "message"=>"Record inserted successfully",
                    "newRecord"=>[
                        "Id"=>$newId,
                        "Date"=>$Date,
                        "Category"=>$Category,
                        "Amount"=>$Amount,
                        "method"=>$method,
                        "recurring"=>$recurring
                    ]
                ]);
            } else {
                echo json_encode(["status"=>"error","message"=>$conn->error]);
            }
        }
        break;

    // ================= DELETE =================
    case 'DELETE':
        if(isset($data['Id'])){
            $Id = $data['Id'];
            $sql = "DELETE FROM `income` WHERE `Id`=$Id";
            if($conn->query($sql)){
                echo json_encode(["status"=>"success","message"=>"Record deleted successfully"]);
            } else {
                echo json_encode(["status"=>"error","message"=>$conn->error]);
            }
        } else {
            echo json_encode(["status"=>"error","message"=>"Id is required for deletion"]);
        }
        break;

    default:
        echo json_encode(["status"=>"error","message"=>"Invalid request method"]);
        break;
}
?>
