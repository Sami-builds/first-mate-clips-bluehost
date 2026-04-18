<?php
// First Mate Clips - Video Upload Handler
// Upload videos to BlueHost

$uploadDir = 'uploads/';

// Create uploads directory if it doesn't exist
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
        $fileName = $_FILES['video']['name'];
        $fileTmp = $_FILES['video']['tmp_name'];
        $fileSize = $_FILES['video']['size'];
        
        // Get file extension
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Allowed extensions
        $allowed = ['mp4', 'mov', 'avi', 'webm', 'mkv'];
        
        if (!in_array($ext, $allowed)) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid file type. Only video files are allowed.'
            ]);
            exit;
        }
        
        // Generate unique filename
        $newName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $fileName);
        $targetPath = $uploadDir . $newName;
        
        if (move_uploaded_file($fileTmp, $targetPath)) {
            echo json_encode([
                'success' => true,
                'file' => $newName,
                'message' => 'Video uploaded successfully!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error uploading file.'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No file uploaded or upload error.'
        ]);
    }
} else {
    // If someone visits upload.php directly, show a message
    echo json_encode([
        'success' => false,
        'message' => 'Upload page. Please use the upload form.'
    ]);
}