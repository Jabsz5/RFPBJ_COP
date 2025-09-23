<?php
	$inData = getRequestInfo();
	
	$firstName = $inData["firstName"] ?? null;
    	$lastName = $inData["lastName"] ?? null;
   	$phone = $inData["phone"] ?? null;
   	$email = $inData["email"] ?? null;
	$contactId = $inData["contactId"] ?? null;
	$userId = $inData["userId"] ?? null;

	$conn = new mysqli("localhost", "TheBeast", "Data=cool", "ContactMgr");
	if ($conn->connect_error) 
	{
		returnWithError( $conn->connect_error );
	} 
	else
	{
		$stmt = $conn->prepare("
            UPDATE Contacts
               SET FirstName = COALESCE(?, FirstName),
                   LastName  = COALESCE(?, LastName),
                   Phone     = COALESCE(?, Phone),
                   Email     = COALESCE(?, Email)
             WHERE ID = ? AND UserID = ?
            LIMIT 1
        ");

		if (!$stmt) {
    		returnWithError("Error with database!\n"); 
			$conn->close();
			exit;
		} 

		$stmt->bind_param("ssssss", $firstName, $lastName, $phone, $email, $contactId, $userId);
		
		if(!$stmt->execute()){
			$stmt->close();
            		$conn->close();
            		returnWithError("edit change fail");
			exit;
		}
		else {
    			returnWithError(""); // edit was successful
		}

		$stmt->close();
		$conn->close();
		returnWithError("");    
	}

	function getRequestInfo()
	{
		return json_decode(file_get_contents('php://input'), true);
	}

	function sendResultInfoAsJson( $obj )
	{
		header('Content-type: application/json');
		echo $obj;
	}
	
	function returnWithError( $err )
	{
		$retValue = '{"error":"' . $err . '"}';
		sendResultInfoAsJson( $retValue );
	}
	
