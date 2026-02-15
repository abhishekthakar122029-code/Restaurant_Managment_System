<?php include("includes/header.php"); ?>

<div class="card p-4 shadow">
    <h2 class="text-danger fw-bold">📞 Contact Thakar Restaurant</h2>

    <p><b>📍 Address:</b> Rajkot, Gujarat, India</p>
    <p><b>📱 Phone:</b> +91 8320994950</p>
    <p><b>📧 Email:</b> thakarrestaurant@gmail.com</p>

    <hr>

    <h4 class="fw-bold">📩 Send Message</h4>

    <form method="POST">
        <input type="text" name="name" class="form-control mt-2" placeholder="Your Name" required>
        <input type="email" name="email" class="form-control mt-2" placeholder="Your Email" required>
        <textarea name="message" class="form-control mt-2" placeholder="Your Message" required></textarea>

        <button name="send" class="btn btn-danger mt-3 w-100">Send Message</button>
    </form>

    <?php
    if(isset($_POST['send'])){
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $message = mysqli_real_escape_string($conn, $_POST['message']);

        $q = "INSERT INTO contact_messages(name,email,message) VALUES('$name','$email','$message')";
        if(mysqli_query($conn,$q)){
            echo "<div class='alert alert-success mt-3'>✅ Message Sent Successfully!</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>❌ Error sending message!</div>";
        }
    }
    ?>

    <hr>

    <h4 class="fw-bold">📍 Google Map Location</h4>
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3672.189770250458!2d72.571362!3d23.022505!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e84f3cbab0a7b%3A0x9c3b11f63a6f6a5d!2sAhmedabad%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1700000000000"
        width="100%" height="300" style="border:0;border-radius:10px;"
        allowfullscreen="" loading="lazy">
    </iframe>

</div>

<?php include("includes/footer.php"); ?>
