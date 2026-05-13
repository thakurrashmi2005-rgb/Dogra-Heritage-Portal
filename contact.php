<?php
// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dogra_heritage_dogri";
$port = 3307; // Aapka specified port

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Form Submission Logic
$show_success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO feedback (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        $show_success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guestbook | Heritage Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Montserrat:wght@400&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --maroon: #380101; --gold: #c5a059; --cream: #f9f6f0; }
        body { font-family: 'Montserrat', sans-serif; background: var(--cream); margin: 0; padding: 50px 20px; }
        .guestbook-header { text-align: center; margin-bottom: 50px; }
        .guestbook-header h1 { font-family: 'Cinzel', serif; color: var(--maroon); letter-spacing: 5px; text-transform: uppercase; }
        
        .container { max-width: 1000px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        
        /* Form Styling */
        .form-box { background: #fff; padding: 40px; border-top: 5px solid var(--maroon); box-shadow: 0 15px 35px rgba(0,0,0,0.05); }
        .form-box h2 { font-family: 'Cinzel'; color: var(--maroon); font-size: 1.2rem; margin-bottom: 25px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-size: 0.7rem; color: var(--gold); font-weight: bold; text-transform: uppercase; margin-bottom: 5px; }
        .input-group input, .input-group textarea { width: 100%; padding: 12px; border: 1px solid #eee; background: #fcfcfc; box-sizing: border-box; }
        
        .btn-submit { width: 100%; padding: 15px; background: var(--maroon); color: var(--gold); border: none; font-family: 'Cinzel'; font-weight: bold; cursor: pointer; transition: 0.3s; letter-spacing: 2px; }
        .btn-submit:hover { background: #000; color: #fff; }

        /* Reviews Sidebar */
        .reviews-sidebar { display: flex; flex-direction: column; gap: 20px; }
        .review-card { background: #fff; padding: 20px; border-left: 4px solid var(--gold); box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
        .review-card p { font-style: italic; color: #555; font-size: 0.95rem; }
        .user-info { display: flex; align-items: center; gap: 10px; margin-top: 10px; }
        .avatar { width: 35px; height: 35px; background: var(--maroon); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="guestbook-header">
    <h1>Guestbook</h1>
    <div style="width: 60px; height: 2px; background: var(--gold); margin: 10px auto;"></div>
</div>

<div class="container">
    <div class="form-box">
        <h2>Share Your Experience</h2>
        <form method="POST" action="">
            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Ranbir Singh" required>
            </div>
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="email@example.com" required>
            </div>
            <div class="input-group">
                <label>Your Message</label>
                <textarea name="message" rows="5" placeholder="Write here..." required></textarea>
            </div>
            <button type="submit" class="btn-submit">Submit Entry</button>
        </form>
    </div>

    <div class="reviews-sidebar">
        <?php
        $fetch = $conn->query("SELECT * FROM feedback ORDER BY id DESC LIMIT 3");
        while($row = $fetch->fetch_assoc()) {
            $initial = strtoupper(substr($row['name'], 0, 1));
            echo "<div class='review-card'>
                    <p>\"{$row['message']}\"</p>
                    <div class='user-info'>
                        <div class='avatar'>$initial</div>
                        <strong>{$row['name']}</strong>
                    </div>
                  </div>";
        }
        ?>
    </div>
</div>

<?php if($show_success): ?>
<script>
    Swal.fire({
        title: 'Thanks!',
        text: 'Your Response has been recorded.',
        icon: 'Success',
        confirmButtonColor: '#380101'
    });
</script>
<?php endif; ?>

</body>
</html>