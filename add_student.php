<?php

include 'header.php';


function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function cleanSkills($string) {
    $skills = explode(',', $string);
    $cleaned = [];
    foreach ($skills as $skill) {
        $trimmed = trim($skill);
        if ($trimmed !== '') {
            $cleaned[] = $trimmed;
        }
    }
    return $cleaned;
}

function saveStudent($name, $email, $skillsArray) {
    $line = $name . ',' . $email . ',' . implode(',', $skillsArray) . "\n";
    file_put_contents('students.txt', $line, FILE_APPEND | LOCK_EX);
}

// Handle form submission
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $skillsString = $_POST['skills'] ?? '';

        if (empty($name) || empty($email) || empty($skillsString)) {
            throw new Exception("All fields are required.");
        }

        $formattedName = formatName($name);

        if (!validateEmail($email)) {
            throw new Exception("Please enter a valid email address.");
        }

        $skillsArray = cleanSkills($skillsString);

        if (empty($skillsArray)) {
            throw new Exception("Please enter at least one skill.");
        }

        saveStudent($formattedName, $email, $skillsArray);

        $message = "Student <strong>$formattedName</strong> added successfully!";
        $messageType = 'success';
    } catch (Exception $e) {
        $message = $e->getMessage();
        $messageType = 'error';
    }
}
?>

<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        background-color: #f9f9f9;
        color: #333;
        margin: 0;
        padding: 40px 20px;
        line-height: 1.6;
    }

    .container {
        max-width: 600px;
        margin: 0 auto;
        background: #fff;
        padding: 30px;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    h2 {
        text-align: center;
        color: #444;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    .message {
        padding: 12px;
        margin: 20px 0;
        border-radius: 4px;
        text-align: center;
        font-weight: bold;
    }

    .message.success {
        background-color: #e6f4ea;
        color: #2d6a4f;
        border: 1px solid #a7d9b8;
    }

    .message.error {
        background-color: #fce8e8;
        color: #a02929;
        border: 1px solid #e0a4a4;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    label {
        font-weight: bold;
        color: #555;
    }

    input[type="text"],
    input[type="email"] {
        width: 100%;
        padding: 10px;
        font-size: 1rem;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    input:focus {
        outline: none;
        border-color: #66afe9;
    }

    button {
        background-color: #007cba;
        color: white;
        padding: 12px;
        font-size: 1.1rem;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    button:hover {
        background-color: #005a87;
    }

    .note {
        text-align: center;
        font-size: 0.9rem;
        color: #777;
        margin-top: 20px;
    }

    @media (max-width: 480px) {
        .container {
            padding: 20px;
        }
    }
</style>

<div class="container">
    <h2>Add Student Info</h2>

    <?php if ($message): ?>
        <div class="message <?= $messageType ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>
            Name
            <input type="text" name="name" placeholder="e.g., John Doe" required>
        </label>

        <label>
            Email
            <input type="email" name="email" placeholder="e.g., john@example.com" required>
        </label>

        <label>
            Skills (comma-separated)
            <input type="text" name="skills" placeholder="e.g., PHP, HTML, CSS" required>
        </label>

        <button type="submit">Add Student</button>
    </form>

    <p class="note">Data will be saved to students.txt</p>
</div>

<?php
// Include footer
include 'footer.php';
?>