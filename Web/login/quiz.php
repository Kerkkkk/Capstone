<?php include('db.php'); ?>
<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StraySmart Quiz</title>
    <style>
        /* Import a clean, modern font */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        
        body { 
            font-family: 'Poppins', sans-serif; 
            margin: 0;
            color: #333;
            /* Using a new dog background image */
            background-image: url('https://images.pexels.com/photos/10398016/pexels-photo-10398016.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=2');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            min-height: 100vh;
        }

        .quiz-container {
            max-width: 800px;
            margin: 4rem auto;
            padding: 2rem;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(5px);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        h2 { 
            font-size: 2.5rem;
            color: #6a1b9a;
            border-bottom: 3px solid #6a1b9a;
            padding-bottom: 0.75rem;
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .question { 
            margin-bottom: 25px; 
            padding: 20px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.8);
            text-align: left;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .option {
            display: block; 
            margin: 8px 0; 
            cursor: pointer;
            padding: 10px;
            border-radius: 8px;
            background-color: #f8f9fa;
            transition: background-color 0.2s ease;
        }
        
        .option:hover {
            background-color: #e2e6ea;
        }
        
        .option input[type="radio"] {
            margin-right: 10px;
        }
        
        label strong {
            font-size: 1.1rem;
        }

        button[type="submit"] {
            background: linear-gradient(45deg, #6a1b9a, #4a148c);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        
        button[type="submit"]:hover {
            transform: scale(1.03) translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }
        
        input[type="text"] {
            padding: 1rem;
            border: 2px solid #ccc;
            border-radius: 50px;
            width: 100%;
            box-sizing: border-box;
            font-size: 1rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: #6a1b9a;
            box-shadow: 0 0 10px rgba(106, 27, 154, 0.5);
        }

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
            backdrop-filter: blur(5px);
        }
        
        .modal-content {
            background-color: #fff;
            margin: auto;
            padding: 30px;
            border: none;
            border-radius: 15px;
            width: 90%;
            max-width: 450px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0,0,0,0.4);
        }
        
        .modal-content button {
            padding: 12px 24px;
            margin: 0 10px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .modal-content .confirm-btn {
            background-color: #6a1b9a;
            color: white;
            border: none;
        }
        
        .modal-content .confirm-btn:hover {
            background-color: #4a148c;
            transform: translateY(-1px);
        }
        
        .modal-content .cancel-btn {
            background-color: #e0e0e0;
            color: #333;
            border: 1px solid #ccc;
        }
        
        .modal-content .cancel-btn:hover {
            background-color: #ccc;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
<div class="quiz-container">
<h2>StraySmart Quiz</h2>
<?php
// Define the quiz questions and correct answers
$questions = [
    ["You see a stray dog limping. What should you do first?", [
        "Approach quickly and grab it",
        "Call local animal rescue",
        "Throw food at it",
        "Ignore it completely"
    ], 1],

    ["Which are signs of illness in strays?", [
        "Active and playful",
        "Lethargy, wounds, or aggression",
        "Smooth coat and clear eyes",
        "Wagging tail"
    ], 1],

    ["What is the most important step after finding a lost pet with a tag?", [
        "Take it home immediately",
        "Take a picture of the pet",
        "Call the number on the tag",
        "Post about it on social media"
    ], 2]
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score = 0;
    foreach ($questions as $i => $q) {
        if (isset($_POST['q'.$i]) && $_POST['q'.$i] == $q[2]) {
            $score++;
        }
    }
    $name = htmlspecialchars($_POST['name']);
    
    // Insert the score into the database
    $stmt = $conn->prepare("INSERT INTO quiz_scores (name, score) VALUES (?, ?)");
    $stmt->bind_param("si", $name, $score);
    $stmt->execute();
    
    echo "<h3>✅ Thanks, $name! You scored $score/" . count($questions) . ".</h3>";
    echo '<p><a href="dashboard.php">View Scoreboard</a></p>';
    exit();
}
?>
<form id="quiz-form" method="POST">
    <label><strong>Your Name:</strong></label><br>
    <input type="text" name="name" required><br><br>
    <?php foreach ($questions as $i => $q): ?>
        <div class="question">
            <p><strong><?= ($i+1).". ".$q[0] ?></strong></p>
            <?php foreach ($q[1] as $j => $option): ?>
                <label class="option">
                    <input type="radio" name="q<?= $i ?>" value="<?= $j ?>" required> <?= $option ?>
                </label>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
    <button type="submit" id="submit-quiz-btn">Submit Answers</button>
</form>
</div>

<!-- Custom Confirmation Modal -->
<div id="submitQuizModal" class="modal">
    <div class="modal-content">
        <p>Are you sure you want to submit your answers?</p>
        <button id="confirmSubmit" class="confirm-btn">Yes, Submit</button>
        <button id="cancelSubmit" class="cancel-btn">Cancel</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const submitQuizModal = document.getElementById('submitQuizModal');
    const submitQuizBtn = document.getElementById('submit-quiz-btn');
    const confirmSubmitBtn = document.getElementById('confirmSubmit');
    const cancelSubmitBtn = document.getElementById('cancelSubmit');
    const quizForm = document.getElementById('quiz-form');

    // Show the modal when the submit button is clicked
    submitQuizBtn.addEventListener('click', (event) => {
        event.preventDefault();
        submitQuizModal.style.display = 'block';
    });

    // Close the modal when the cancel button is clicked
    cancelSubmitBtn.addEventListener('click', () => {
        submitQuizModal.style.display = 'none';
    });

    // Submit the form when the confirmation button is clicked
    confirmSubmitBtn.addEventListener('click', () => {
        quizForm.submit();
    });

    // Close the modal if the user clicks outside of it
    window.addEventListener('click', (event) => {
        if (event.target === submitQuizModal) {
            submitQuizModal.style.display = 'none';
        }
    });
});
</script>
</body>
</html>
