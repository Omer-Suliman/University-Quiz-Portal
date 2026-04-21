// We expect a globally defined `questions` array from index.php

let currentQuestionIndex = 0;
let score = 0;

document.addEventListener("DOMContentLoaded", () => {
    const questionText = document.getElementById('question-text');
    const progressText = document.getElementById('progress');
    const resultContainer = document.getElementById('result-container');
    const questionBox = document.getElementById('question-box');

    // 2. Load the current question
    function loadQuestion() {
        if (typeof questions === 'undefined' || questions.length === 0) {
            questionText.innerText = "No questions found in database!";
            return;
        }

        const q = questions[currentQuestionIndex];
        questionText.innerText = q.question_text;
        document.getElementById('opt1').innerText = q.option_1;
        document.getElementById('opt2').innerText = q.option_2;
        document.getElementById('opt3').innerText = q.option_3;
        document.getElementById('opt4').innerText = q.option_4;
        
        progressText.innerText = `Question ${currentQuestionIndex + 1} of ${questions.length}`;
    }

    // 3. Handle Answer Click
    window.checkAnswer = function(selectedOption) {
        if (typeof questions === 'undefined' || questions.length === 0) return;
        const q = questions[currentQuestionIndex];
        
        // Note: correct_option from DB is stored as a string or number (1-4)
        if (selectedOption == q.correct_option) {
            score++;
        }

        currentQuestionIndex++;

        if (currentQuestionIndex < questions.length) {
            loadQuestion();
        } else {
            showResults();
        }
    };

    // 4. Show final score
    function showResults() {
        questionBox.style.display = 'none';
        resultContainer.style.display = 'block';
        document.getElementById('final-score').innerText = `Your Score: ${score} / ${questions.length}`;
    }

    // Start the quiz on page load
    loadQuestion();
});
