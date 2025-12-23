<?php
// Include header
include 'header.php';


function uploadPortfolioFile($file) {
    $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    $uploadDir = 'uploads/';

    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("File upload failed. Please try again.");
    }

    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception("Only PDF, JPG, and PNG files are allowed.");
    }

   
    if ($file['size'] > $maxSize) {
        throw new Exception("File size must be less than 2MB.");
    }

   
    $originalName = basename($file['name']);
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $newName = time() . '_' . uniqid() . '.' . $ext;
    $targetPath = $uploadDir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new Exception("Failed to save the file on the server.");
    }

    return $newName;
}

// Handle form submission
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['portfolio']) && $_FILES['portfolio']['error'] !== UPLOAD_ERR_NO_FILE) {
        try {
            $uploadedFile = uploadPortfolioFile($_FILES['portfolio']);
            $message = "File uploaded successfully: <strong>$uploadedFile</strong>";
            $messageType = 'success';
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
            $messageType = 'error';
        }
    } else {
        $message = "Please select a file to upload.";
        $messageType = 'error';
    }
}
?>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #333;
        margin: 0;
        padding: 40px 20px;
        min-height: 100vh;
    }

    .container {
        max-width: 600px;
        margin: 0 auto;
        background: white;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    h2 {
        font-size: 2.2rem;
        color: #4c51bf;
        margin-bottom: 10px;
    }

    p.info {
        color: #718096;
        font-size: 1.1rem;
        margin-bottom: 30px;
    }

    form {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
    }

    .file-input-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
        max-width: 400px;
    }

    .file-input-wrapper input[type=file] {
        position: absolute;
        left: -9999px;
    }

    .file-input-label {
        display: block;
        padding: 16px 20px;
        background: #f7fafc;
        border: 2px dashed #cbd5e0;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1.1rem;
        color: #4a5568;
    }

    .file-input-label:hover {
        border-color: #667eea;
        background: #edf2f7;
    }

    .file-input-label i {
        font-style: normal;
        color: #667eea;
    }

    button {
        background: #667eea;
        color: white;
        border: none;
        padding: 14px 40px;
        font-size: 1.1rem;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    button:hover {
        background: #5a67d8;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    .message {
        padding: 15px 25px;
        border-radius: 12px;
        margin: 20px 0;
        font-weight: 500;
        font-size: 1.05rem;
    }

    .message.success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .message.error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    @media (max-width: 480px) {
        .container {
            padding: 30px 20px;
            margin: 20px;
        }

        h2 {
            font-size: 1.8rem;
        }
    }
</style>

<div class="container">
    <h2>Upload Portfolio File</h2>
    <p class="info">Allowed formats: PDF, JPG, PNG &nbsp;•&nbsp; Maximum size: 2MB</p>

    <?php if ($message): ?>
        <div class="message <?= $messageType ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="file-input-wrapper">
            <input type="file" name="portfolio" id="portfolio" required accept=".pdf,.jpg,.jpeg,.png">
            <label for="portfolio" class="file-input-label">
                <i>📎 Click to select a file</i><br>
                <small>or drag & drop here</small>
            </label>
        </div>
        <button type="submit">Upload File</button>
    </form>
</div>

<?php
// Include footer
include 'footer.php';
?>