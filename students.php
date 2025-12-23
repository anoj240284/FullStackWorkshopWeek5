<?php
// Include header
include 'header.php';
?>

<style>
    body {
        font-family: 'Inter', 'Arial', sans-serif;
        background-color: #f0f4f8;
        color: #1a202c;
        margin: 0;
        padding: 30px 15px;
        min-height: 100vh;
        box-sizing: border-box;
    }

    h2 {
        text-align: center;
        font-size: 2.3rem;
        color: #2d3748;
        margin: 40px 0 30px;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    h2::before {
        content: '📋 ';
        font-size: 1.8rem;
    }

    ul {
        list-style: none;
        padding: 0;
        max-width: 1000px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    ul li {
        background: linear-gradient(145deg, #ffffff, #e6e6e6);
        border-radius: 15px;
        padding: 20px 25px;
        margin: 10px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease-in-out;
        position: relative;
        border: 1px solid #e2e8f0;
    }

    ul li:hover {
        transform: scale(1.03);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        background: #ffffff;
    }

    ul li div {
        margin: 10px 0;
        font-size: 1rem;
    }

    ul li strong {
        color: #4a5568;
        font-weight: 600;
        display: inline-block;
        width: 100px;
        text-transform: uppercase;
        font-size: 0.95rem;
    }

    .skills {
        background: #edf2f7;
        padding: 8px 12px;
        border-radius: 8px;
        color: #2b6cb0;
        font-weight: 500;
        display: inline-block;
        margin-left: 10px;
    }

    p {
        text-align: center;
        font-size: 1.3rem;
        color: #718096;
        margin: 60px 0;
        font-weight: 500;
    }

    /* Responsive */
    @media (max-width: 600px) {
        ul li {
            width: 100%;
            margin: 10px 0;
        }

        ul li strong {
            display: block;
            width: auto;
            margin-bottom: 5px;
        }

        .skills {
            margin-left: 0;
            margin-top: 5px;
        }
    }
</style>

<h2>View Students</h2>
<?php

if (file_exists('students.txt')) {
    $lines = file('students.txt'); 
    if (!empty($lines)) {
        echo "<ul>";
        foreach ($lines as $line) {
            $parts = explode(',', trim($line)); 
            if (count($parts) >= 3) {
                $name = $parts[0];
                $email = $parts[1];
                $skills = array_slice($parts, 2);
                echo "<li>";
                echo "<div><strong>Name:</strong> $name</div>";
                echo "<div><strong>Email:</strong> $email</div>";
                echo "<div><strong>Skills:</strong> <span class='skills'>" . implode(', ', $skills) . "</span></div>";
                echo "</li>";
            }
        }
        echo "</ul>";
    } else {
        echo "<p>No students added yet.</p>";
    }
} else {
    echo "<p>No students file found.</p>";
}
?>

<?php
// Include footer
include 'footer.php';
?>