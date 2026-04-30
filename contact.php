<?php
session_start();
include('include/header.php');

$message = $_SESSION['SESSION_MESSAGE'] ?? '';
$messageType = $_SESSION['SESSION_MESSAGE_TYPE'] ?? '';
unset($_SESSION['SESSION_MESSAGE'], $_SESSION['SESSION_MESSAGE_TYPE']);
?>

<main class="py-5">
    <section class="contact container p-3">
        <div class="row">
            <div class="col-md-6">
                <div class="heading">
                    <h2>Contact</h2>
                </div>
                <?php if ($message): ?>
                    <div class="form-alert <?= $messageType === 'success' ? 'success' : 'error' ?>">
                        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
                <div class="form">
                    <form id="contactForm" method="post" action="handle_form_data.php">
                        <div class="form-group">
                            <input type="text" name="name" id="name" placeholder=" " required autocomplete="name">
                            <label for="name" class="floating-label">Name</label>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" id="email" placeholder=" " required autocomplete="email">
                            <label for="email" class="floating-label">Email</label>
                        </div>
                        <div class="form-group">
                            <input type="number" max="9999999999" min="1111111111"  name="phone" id="phone" placeholder=" " required autocomplete="phone">
                            <label for="phone" class="floating-label">Phone No.</label>
                        </div>
                        <div class="form-group textarea-group">
                            <textarea name="message" id="message" placeholder=" " required></textarea>
                            <label for="message" class="floating-label">Message for us...</label>
                        </div>
                        <button class="button" id="submit-form" type="submit">
                            <span class="text-top">Submit</span>
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-md-6">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11086.931724888735!2d81.00128316731772!3d26.799943141021867!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399be35e06ebb8cf%3A0x7a4b6ebccb850f37!2sAhmamau%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1776141150342!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
</main>


<?php include('include/footer.php'); ?>