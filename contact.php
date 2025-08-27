<?php include('partials-front/menu.php'); ?>

<!-- CONTACT Section Starts Here -->
<section class="food-search text-center">
    <div class="container">
        <h2>Contact <span class="text-white">Us</span></h2>
        <p>If you have any questions, feedback, or inquiries, please reach out to us below.</p>
    </div>
</section>

<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Get in Touch</h2>

        <?php
            if(isset($_SESSION['contact-msg'])) {
                echo $_SESSION['contact-msg'];
                unset($_SESSION['contact-msg']);
            }
        ?>

        <form action="" method="POST" class="order">
            <fieldset>
                <legend>Your Details</legend>
                <div class="order-label">Full Name</div>
                <input type="text" name="full_name" placeholder="E.g. John Doe" class="input-responsive" required>

                <div class="order-label">Email</div>
                <input type="email" name="email" placeholder="E.g. john@example.com" class="input-responsive" required>

                <div class="order-label">Subject</div>
                <input type="text" name="subject" placeholder="Message subject" class="input-responsive" required>

                <div class="order-label">Message</div>
                <textarea name="message" rows="5" placeholder="Write your message here..." class="input-responsive" required></textarea>

                <input type="submit" name="submit" value="Send Message" class="btn btn-primary">
            </fieldset>
        </form>

        <br><br>
        <h3 class="text-center">Our Contact Information</h3>
        <p class="text-center">📍 Wow Foods, Kumasi, Bantama Ghana</p>
        <p class="text-center">📞 +233 24 123 4567</p>
        <p class="text-center">📧 info@wowfoods.com</p>
    </div>
</section>
<!-- CONTACT Section Ends Here -->

<?php include('partials-front/footer.php'); ?>

<?php
    // Handle form submission
    if(isset($_POST['submit'])){
        $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $subject = mysqli_real_escape_string($conn, $_POST['subject']);
        $message = mysqli_real_escape_string($conn, $_POST['message']);

        $sql = "INSERT INTO tbl_contact SET
            full_name='$full_name',
            email='$email',
            subject='$subject',
            message='$message'
        ";

        $res = mysqli_query($conn, $sql);

        if($res==true){
            $_SESSION['contact-msg'] = "<div class='success text-center'>Message sent successfully. We will get back to you soon.</div>";
            header("location:".SITEURL.'contact.php');
        } else {
            $_SESSION['contact-msg'] = "<div class='error text-center'>Failed to send message. Try again later.</div>";
            header("location:".SITEURL.'contact.php');
        }
    }
?>