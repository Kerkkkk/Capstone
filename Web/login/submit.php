<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "pawconnect_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle new comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_text'])) {
    $report_id = intval($_POST['report_id']);
    $commenter_name = htmlspecialchars($_POST['commenter_name']);
    $comment_text = htmlspecialchars($_POST['comment_text']);

    $stmt = $conn->prepare("INSERT INTO comments (report_id, commenter_name, comment_text) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $report_id, $commenter_name, $comment_text);
    $stmt->execute();
    $stmt->close();

    // Redirect back to prevent resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Fetch reports
$result = $conn->query("SELECT * FROM reports ORDER BY created_at DESC");

// Fetch comments grouped by report
$commentsResult = $conn->query("SELECT * FROM comments ORDER BY created_at ASC");
$commentsByReport = [];
while ($cRow = $commentsResult->fetch_assoc()) {
    $commentsByReport[$cRow['report_id']][] = $cRow;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PawConnect - Newsfeed</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
:root {
  --primary:#1877f2;
  --primary-dark:#145dbf;
  --bg:#f0f2f5;
  --text-dark:#050505;
  --text-gray:#65676b;
  --white:#fff;
}

body {
  font-family: 'Poppins', sans-serif;
  background:var(--bg);
  margin:0;
  padding:0;
  color:var(--text-dark);
}

/* Container */
.feed-container {
  max-width: 700px;
  margin: 2rem auto;
  padding:0 1rem;
}

/* Header */
h2 {
  font-weight:700;
  margin-bottom:1.5rem;
  color:var(--primary);
}

.back-btn {
  display:inline-block;
  margin-bottom:1.5rem;
  padding:10px 20px;
  background:var(--primary);
  color:#fff;
  text-decoration:none;
  border-radius:30px;
  font-weight:bold;
  transition:background 0.3s ease;
}
.back-btn:hover { background:var(--primary-dark); }

/* Post Card */
.post {
  background:var(--white);
  margin-bottom:1.5rem;
  padding:1rem 1.5rem;
  border-radius:16px;
  box-shadow:0 6px 20px rgba(0,0,0,0.08);
  transition: transform .2s ease, box-shadow .2s ease;
}
.post:hover {
  transform: translateY(-2px);
  box-shadow:0 8px 28px rgba(0,0,0,0.12);
}

.post-header {
  display:flex;
  align-items:center;
  gap:0.8rem;
}
.avatar {
  width:40px;
  height:40px;
  border-radius:50%;
  background:var(--primary);
  color:#fff;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:600;
  font-size:1rem;
}
.post h3 {
  margin:0;
  font-size:1rem;
  font-weight:600;
}

.post small {
  display:block;
  margin-top:0.1rem;
  font-size:0.8rem;
  color:var(--text-gray);
}

.post p {
  margin:0.75rem 0;
  line-height:1.4;
}

.post img {
  max-width:100%;
  border-radius:12px;
  margin-top:0.5rem;
  box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

/* Action Buttons */
.actions {
  display:flex;
  gap:1rem;
  margin-top:0.8rem;
  border-top:1px solid #eee;
  padding-top:0.5rem;
}
.actions button {
  flex:1;
  background:none;
  border:none;
  cursor:pointer;
  color:var(--text-gray);
  font-weight:600;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:0.3rem;
  padding:6px 0;
  border-radius:8px;
  transition:background .2s ease, color .2s ease;
}
.actions button:hover {
  background:#f0f2f5;
  color:var(--primary-dark);
}

/* Comments Section */
.comments {
  margin-top:1rem;
  padding-top:1rem;
  border-top:1px solid #ddd;
}

.comments h4 {
  margin:0 0 0.75rem 0;
  font-size:0.95rem;
  color:var(--text-gray);
  font-weight:500;
  display:flex;
  align-items:center;
  justify-content:space-between;
  cursor:pointer;
}

/* Single Comment */
.comment {
  background:#f0f2f5;
  padding:0.6rem 0.8rem;
  border-radius:8px;
  margin-bottom:0.6rem;
  font-size:0.9rem;
  line-height:1.3;
  animation:fadeIn 0.3s ease;
}
.comment strong {
  color:var(--primary-dark);
}

.comment small {
  display:block;
  font-size:0.7rem;
  color:var(--text-gray);
  margin-top:0.2rem;
}

/* Add Comment Form */
.comment-form {
  margin-top:0.75rem;
  background:#f9fafb;
  padding:0.8rem;
  border-radius:8px;
  box-shadow: inset 0 0 4px rgba(0,0,0,0.02);
}

.comment-form input[type="text"], 
.comment-form textarea {
  padding:10px;
  margin-bottom:8px;
  border:1px solid #ccc;
  border-radius:20px;
  font-size:0.9rem;
  width:100%;
  resize:none;
  outline:none;
}

.comment-form textarea {
  border-radius:12px;
}

.comment-form button {
  background:var(--primary);
  color:white;
  border:none;
  padding:7px 18px;
  border-radius:20px;
  cursor:pointer;
  font-size:0.85rem;
  font-weight:600;
  float:right;
  transition:background 0.3s ease;
}
.comment-form button:hover {
  background:var(--primary-dark);
}

/* Animations */
@keyframes fadeIn {
  from {opacity:0;transform:translateY(3px);}
  to {opacity:1;transform:translateY(0);}
}

/* Dark Mode */
body.dark {
  background:#18191a;
  color:#e4e6eb;
}
body.dark .post {
  background:#242526;
  color:#e4e6eb;
  box-shadow:none;
}
body.dark .comment {
  background:#3a3b3c;
}
body.dark .comment-form {
  background:#3a3b3c;
}
body.dark .back-btn {
  background:#3a3b3c;
  color:#e4e6eb;
}
.toggle-dark {
  position:fixed;
  right:20px;
  top:20px;
  background:var(--primary);
  color:#fff;
  padding:8px 12px;
  border-radius:20px;
  font-size:0.8rem;
  cursor:pointer;
}
</style>
</head>
<body>
<div class="toggle-dark" onclick="toggleDark()">🌙 Dark Mode</div>

<div class="feed-container">
    <h2 style="text-align:center;">🐾 PawConnect Newsfeed</h2>
    <div style="text-align:center;">
        <a href="index.php" class="back-btn">⬅ </a>
    </div>

    <?php while($row = $result->fetch_assoc()): ?>
        <div class="post">
            <div class="post-header">
                <div class="avatar"><?php echo strtoupper(substr($row['reporter_name'],0,1)); ?></div>
                <div>
                    <h3><?php echo htmlspecialchars($row['reporter_name']); ?></h3>
                    <small>Posted on: <?php echo $row['created_at']; ?></small>
                </div>
            </div>
            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
            <?php if(!empty($row['image_path']) && file_exists($row['image_path'])): ?>
                <img src="<?php echo $row['image_path']; ?>" alt="Uploaded Image">
            <?php endif; ?>

            <div class="actions">
                <button onclick="likePost(this)"><span>👍</span> Like <span class="like-count">0</span></button>
                <button onclick="sharePost('<?php echo addslashes($row['description']); ?>')"><span>🔗</span> Share</button>
            </div>

            <!-- Comments Section -->
            <div class="comments">
                <h4 onclick="toggleComments(this)">Comments ▼</h4>
                <div class="comment-list">
                <?php if (!empty($commentsByReport[$row['id']])): ?>
                    <?php foreach ($commentsByReport[$row['id']] as $comment): ?>
                        <div class="comment">
                            <strong><?php echo htmlspecialchars($comment['commenter_name']); ?>:</strong>
                            <?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?>
                            <small><?php echo $comment['created_at']; ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="font-size:0.85rem;color:var(--text-gray);">No comments yet.</p>
                <?php endif; ?>
                </div>

                <!-- Add Comment Form -->
                <form class="comment-form" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                    <input type="hidden" name="report_id" value="<?php echo $row['id']; ?>">
                    <input type="text" name="commenter_name" placeholder="Your name..." required>
                    <textarea name="comment_text" rows="2" placeholder="Write a comment..." required></textarea>
                    <button type="submit">Comment</button>
                </form>
                <div style="clear:both;"></div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<script>
// Dark mode toggle
function toggleDark() {
    document.body.classList.toggle('dark');
}

// Like button
function likePost(btn) {
    let countSpan = btn.querySelector('.like-count');
    let count = parseInt(countSpan.textContent);
    count++;
    countSpan.textContent = count;
    btn.style.color = '#1877f2';
}

// Share button
function sharePost(text) {
    navigator.clipboard.writeText(text).then(()=>{
        alert("Post copied to clipboard!");
    });
}

// Collapse/expand comments
function toggleComments(header){
    const commentList = header.nextElementSibling;
    commentList.style.display = (commentList.style.display==='none') ? 'block' : 'none';
}
</script>
</body>
</html>
