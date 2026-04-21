<?php
// Include the database connection
include 'includes/db.php';

$message = "";

// Ensure an ID is provided
if (!isset($_GET['id']) && !isset($_POST['id'])) {
    header("Location: admin.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)$_POST['id'];

// --- UPDATE HANDLING (FORM SUBMISSION) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update') {
    // Sanitize input
    $q_text = $conn->real_escape_string($_POST['question_text']);
    $opt1 = $conn->real_escape_string($_POST['option_1']);
    $opt2 = $conn->real_escape_string($_POST['option_2']);
    $opt3 = $conn->real_escape_string($_POST['option_3']);
    $opt4 = $conn->real_escape_string($_POST['option_4']);
    $correct = (int)$_POST['correct_option'];

    $update_sql = "UPDATE questions SET 
                    question_text = '$q_text', 
                    option_1 = '$opt1', 
                    option_2 = '$opt2', 
                    option_3 = '$opt3', 
                    option_4 = '$opt4', 
                    correct_option = '$correct' 
                   WHERE id = $id";

    if ($conn->query($update_sql) === TRUE) {
        $message = "<div class='alert alert-success'>Question updated successfully! <a href='admin.php'>Return to Dashboard</a></div>";
    } else {
        $message = "<div class='alert alert-error'>Error updating question: " . $conn->error . "</div>";
    }
}

// --- FETCH SPECIFIC QUESTION DATA ---
$fetch_sql = "SELECT * FROM questions WHERE id = $id";
$result = $conn->query($fetch_sql);

if ($result->num_rows == 0) {
    die("Question not found.");
}

$question = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Question | Quiz Administration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="admin-page">

<div class="container">
    <div style="margin-bottom: 20px;">
        <a href="admin.php" style="text-decoration: none; color: var(--brand-navy); font-weight: 500;">
            &larr; Back to Dashboard
        </a>
    </div>

    <?php echo $message; ?>

    <div class="card">
        <h2>Edit Question (ID: <?php echo $id; ?>)</h2>
        
        <form method="POST" action="edit.php">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            
            <div class="form-group">
                <label>Question Text</label>
                <textarea name="question_text" rows="3" required><?php echo htmlspecialchars($question['question_text']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Option 1</label>
                <input type="text" name="option_1" value="<?php echo htmlspecialchars($question['option_1']); ?>" required>
            </div>

            <div class="form-group">
                <label>Option 2</label>
                <input type="text" name="option_2" value="<?php echo htmlspecialchars($question['option_2']); ?>" required>
            </div>

            <div class="form-group">
                <label>Option 3</label>
                <input type="text" name="option_3" value="<?php echo htmlspecialchars($question['option_3']); ?>" required>
            </div>

            <div class="form-group">
                <label>Option 4</label>
                <input type="text" name="option_4" value="<?php echo htmlspecialchars($question['option_4']); ?>" required>
            </div>

            <div class="form-group">
                <label>Correct Option Number (1-4)</label>
                <input type="number" name="correct_option" min="1" max="4" value="<?php echo $question['correct_option']; ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Update Question</button>
        </form>
    </div>
</div>

</body>
</html>
