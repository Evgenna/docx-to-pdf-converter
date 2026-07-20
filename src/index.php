<?php

require_once "converter.php";
require_once "response.php";

// Only POST methods allowed
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendError("Unsupported method", 405);
}
    
// Ensure a file is loaded
if (!isset($_FILES['file'])) {
    sendError("No file uploaded", 400);
}

// Create a temporary DOCX file
$tmpInput = createTempDocx();

// Save the uploaded file to a temporary location
if(!move_uploaded_file($_FILES['file']['tmp_name'], $tmpInput)){
    cleanup($tmpInput);
    sendError("Failed to upload file", 500);
}

// Convert the uploaded DOCX to PDF and return it to the client
try{
    $pdfPath = convertToPDF($tmpInput);
    sendPdf($pdfPath);
} catch(Exception $ex){
    sendError($ex->getMessage(), 500);
} finally {
    cleanup($tmpInput, $pdfPath ?? "");
}
?>