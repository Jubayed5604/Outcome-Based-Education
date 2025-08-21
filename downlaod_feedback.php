<?php
if (isset($_GET['batch']) && isset($_GET['department'])) {
    $batch = $_GET['batch'];
    $department = $_GET['department'];

    // Define the main directory path for batch and department
    $mainFeedbackDir = 'course_feedback_students/batch_' . $batch . '/dept_' . $department;
    
    // Define the zip file name and path
    $zipFileName = "feedback_batch_{$batch}_dept_{$department}.zip";
    $zipFilePath = __DIR__ . '/' . $zipFileName;  // Ensure the correct path

    // Check if the directory exists
    if (!is_dir($mainFeedbackDir)) {
        echo "The specified batch/department directory does not exist: $mainFeedbackDir";
        exit;
    }

    // Create a new ZipArchive instance
    $zip = new ZipArchive();

    // Try to open the zip file for writing
    if ($zip->open($zipFilePath, ZipArchive::CREATE) === TRUE) {
        // Create an iterator to loop through the files
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($mainFeedbackDir),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        // Iterate through the files in the batch/department directory
        foreach ($files as $name => $file) {
            // Skip directories, only process PDF files
            if (!$file->isDir() && strtolower($file->getExtension()) === 'pdf') {
                $filePath = $file->getRealPath();
                // Create the relative path for the file inside the zip
                $relativePath = str_replace($mainFeedbackDir . '/', '', $filePath);

                // Add the file to the zip archive
                $zip->addFile($filePath, $relativePath);
            }
        }

        // Close the zip archive
        if ($zip->close()) {
            // Check if the ZIP file exists after closure
            if (!file_exists($zipFilePath)) {
                echo "ZIP file was not created successfully.";
                exit;
            }

            // Send the appropriate headers to download the zip file
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . $zipFileName . '"');
            header('Content-Length: ' . filesize($zipFilePath));

            // Read and output the zip file to the browser
            readfile($zipFilePath);

            // Delete the zip file after the download
            unlink($zipFilePath);  // Delete the temp ZIP file after download
            exit();
        } else {
            echo "Error creating the zip archive.";
        }
    } else {
        echo "Error opening the zip archive.";
    }
} else {
    echo "Invalid parameters. Batch and department must be selected.";
}
?>
