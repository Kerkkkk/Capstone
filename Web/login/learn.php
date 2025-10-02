<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Quiz Editor - PawConnect</title>
<link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600&display=swap" rel="stylesheet">
<style>
    /* General page styles */
    body {
        margin: 0;
        background-color: #ffffff; /* white background */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Container for the admin quiz editor */
    .learn-container {
        background-color: #ffffff;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        animation: fadeIn 0.8s ease;
    }

    /* Editor card */
    .learning-card {
        background-color: #f9f9f9;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        max-width: 600px;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .learning-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
    }

    .learning-card h2 {
        color: #4CAF50;
        margin-top: 0;
        border-bottom: 2px solid #4CAF50;
        padding-bottom: 0.75rem;
        margin-bottom: 1.5rem;
        font-weight: 600;
    }

    .learning-card label {
        display: block;
        text-align: left;
        margin: 0.5rem 0 0.2rem 0;
        font-weight: 600;
        color: #333;
    }

    .learning-card input[type="text"],
    .learning-card textarea {
        width: 100%;
        padding: 0.6rem;
        margin-bottom: 1rem;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-family: 'Segoe UI', sans-serif;
        font-size: 1rem;
    }

    .learning-card button {
        background-color: #4CAF50;
        color: white;
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 50px;
        cursor: pointer;
        font-weight: bold;
        font-size: 1rem;
        transition: background-color 0.3s ease, transform 0.2s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        margin-top: 1rem;
    }

    .learning-card button:hover {
        background-color: #388E3C;
        transform: translateY(-3px);
    }

    /* Custom modal styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.6);
        padding-top: 15%;
    }

    .modal-content {
        background-color: #fff;
        margin: auto;
        padding: 30px;
        border: none;
        border-radius: 10px;
        width: 90%;
        max-width: 400px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        animation: popIn 0.3s ease;
    }

    .modal-content p {
        font-size: 1.2rem;
        margin-bottom: 25px;
    }

    .modal-content button {
        padding: 10px 20px;
        margin: 0 10px;
        border-radius: 5px;
        font-size: 1rem;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .modal-content .confirm-btn {
        background-color: #4CAF50;
        color: white;
        border: none;
    }

    .modal-content .confirm-btn:hover {
        background-color: #388E3C;
        transform: translateY(-2px);
    }

    .modal-content .cancel-btn {
        background-color: #e0e0e0;
        color: #333;
        border: 1px solid #ccc;
    }

    .modal-content .cancel-btn:hover {
        background-color: #ccc;
        transform: translateY(-2px);
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes popIn {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>
</head>
<body>

<div class="learn-container">
    <div class="learning-card">
        <h2>Admin Quiz Editor</h2>
        <form id="quiz-form" action="save_quiz.php" method="post">
            <label for="question">Question:</label>
            <textarea name="question" id="question" rows="3" placeholder="Enter quiz question" required></textarea>

            <label for="option1">Option 1:</label>
            <input type="text" name="option1" id="option1" placeholder="Option 1" required>

            <label for="option2">Option 2:</label>
            <input type="text" name="option2" id="option2" placeholder="Option 2" required>

            <label for="option3">Option 3:</label>
            <input type="text" name="option3" id="option3" placeholder="Option 3" required>

            <label for="option4">Option 4:</label>
            <input type="text" name="option4" id="option4" placeholder="Option 4" required>

            <label for="answer">Correct Answer:</label>
            <select name="answer" id="answer" required>
                <option value="">Select correct option</option>
                <option value="option1">Option 1</option>
                <option value="option2">Option 2</option>
                <option value="option3">Option 3</option>
                <option value="option4">Option 4</option>
            </select>

            <button type="submit" id="start-quiz-btn">Save Question</button>
        </form>
    </div>
</div>

<!-- Custom Confirmation Modal -->
<div id="startQuizModal" class="modal">
    <div class="modal-content">
        <p>Are you sure you want to save this question?</p>
        <button id="confirmStartQuiz" class="confirm-btn">Yes, Save!</button>
        <button id="cancelStartQuiz" class="cancel-btn">Cancel</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const startQuizModal = document.getElementById('startQuizModal');
    const startQuizBtn = document.getElementById('start-quiz-btn');
    const confirmStartQuizBtn = document.getElementById('confirmStartQuiz');
    const cancelStartQuizBtn = document.getElementById('cancelStartQuiz');
    const quizForm = document.getElementById('quiz-form');

    // Open modal on button click
    startQuizBtn.addEventListener('click', (event) => {
        event.preventDefault();
        startQuizModal.style.display = 'block';
    });

    // Cancel button closes modal
    cancelStartQuizBtn.addEventListener('click', () => {
        startQuizModal.style.display = 'none';
    });

    // Confirm button submits the form
    confirmStartQuizBtn.addEventListener('click', () => {
        quizForm.submit();
    });

    // Click outside modal closes it
    window.addEventListener('click', (event) => {
        if (event.target === startQuizModal) {
            startQuizModal.style.display = 'none';
        }
    });
});
</script>

</body>
</html>
