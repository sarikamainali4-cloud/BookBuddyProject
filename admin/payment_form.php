<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to make a payment.");
}

$user_id = $_SESSION['user_id']; // logged-in user
$book_id = $_GET['book_id'] ?? 0;

if (!$book_id) {
    echo "<script>alert('Invalid book.'); window.location.href='homepage.php';</script>";
    exit();
}

$_SESSION['premium_book_id'] = $book_id;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Complete Payment</title>
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
<h2>Premium Access - 2000 Rs</h2>
<form id="payment-form">
    <div id="card-element"></div>
    <button type="submit">Pay 2000 Rs</button>
</form>

<script>
const stripe = Stripe('pk_test_51RKeM1P88yVPWL38XW7SQcRbnhfetYGNpdlVx0yCFBLHUwSzpb5glsTSkIfBfgTIJxkFW7UoFUT4D0kpq4iuP4Si007jjXk533'); 
const elements = stripe.elements();
const card = elements.create('card');
card.mount('#card-element');

const form = document.getElementById('payment-form');
form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const {token, error} = await stripe.createToken(card);
    if (error) {
        alert(error.message);
    } else {
        // send token to charge.php
        fetch('charge.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                stripeToken: token.id,
                book_id: <?php echo $book_id; ?>,
                amount: 2000
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'payment-success.php';
            } else {
                alert(data.message);
            }
        });
    }
});
</script>
</body>
</html>
