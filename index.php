<?php
// Include the external database connection
include 'includes/db.php';

// Fetch all questions
$sql = "SELECT * FROM questions";
$result = $conn->query($sql);

$questions_array = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $questions_array[] = $row;
    }
}

// Convert the PHP array into a JSON string for JavaScript to use
$json_questions = json_encode($questions_array);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Quiz Portal</title>
    <!-- Link external CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="quiz-page">

<div class="container quiz-container" id="quiz-container">
    <div id="question-box">
        <div class="progress" id="progress">Loading...</div>
        <h2 id="question-text">Loading question...</h2>
        <div class="options-container">
            <button class="btn btn-outline" onclick="checkAnswer(1)" id="opt1">Option 1</button>
            <button class="btn btn-outline" onclick="checkAnswer(2)" id="opt2">Option 2</button>
            <button class="btn btn-outline" onclick="checkAnswer(3)" id="opt3">Option 3</button>
            <button class="btn btn-outline" onclick="checkAnswer(4)" id="opt4">Option 4</button>
        </div>
    </div>

    <div id="result-container">
        <h2>Quiz Completed!</h2>
        <p class="score-text" id="final-score"></p>
        <button class="btn btn-outline" onclick="location.reload()" style="margin-top:20px;">Restart Quiz</button>
    </div>
</div>

<!-- Output PHP data to a JS variable BEFORE loading the external JS file -->
<script>
    const questions = <?php echo $json_questions; ?>;
</script>

<!-- Link external JavaScript -->
<script src="js/quiz.js"></script>

</body>
</html>