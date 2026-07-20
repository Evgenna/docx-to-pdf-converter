<?php 
/**
 * Send pdf in response
 *
 * @param string $pdfPath
 * @return void
 */
function sendPdf(string $pdfPath){
    header("Content-Type: application/pdf");
    header("Content-Disposition: attachment; filename=\"result.pdf\"");
    readfile($pdfPath);
}

/**
 * Send http error
 *
 * @param string $message
 * @param integer $status
 * @return void
 */
function sendError(string $message, int $status){
    http_response_code($status);
    echo $message;
    exit;
}
?>