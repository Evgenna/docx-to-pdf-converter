<?php

/**
 * Create file in temporary directory
 *
 * @return string temp file path
 */
function createTempDocx(): string
{
    $tmpInput = tempnam("/tmp", "doc_");
    $newInput = $tmpInput . ".docx";
    rename($tmpInput, $newInput);

    return $newInput;
}

/**
 * Convert input file to pdf
 *
 * @param string $inputPath
 * @return string
 */
function convertToPDF(string $inputPath): string{
    $tmpDir = dirname($inputPath);

    // Execute cmd convert command
    $cmd = sprintf(
        'soffice --headless --convert-to pdf --outdir %s %s 2>&1',
        escapeshellarg($tmpDir),
        escapeshellarg($inputPath)
    );

    exec($cmd, $output, $code);

    if ($code !== 0) {
        throw new Exception("Ошибка:\n" . implode("\n", $output));
    }

    // Rename output file to .pdf
    $pdfPath = preg_replace('/\.docx$/', '.pdf', $inputPath);

    if (!file_exists($pdfPath)) {
        throw new Exception("PDF was not created");
    }

    return $pdfPath;
}

/**
 * Delete files from temporary folder
 *
 * @param string ...$files
 * @return void
 */
function cleanup(string ...$files): void{
    foreach($files as $file){
        if(file_exists($file)){
            unlink($file);
        }
    }
}
?>