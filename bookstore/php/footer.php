<?php
/**
 * footer.php
 * Reusable footer include for all pages.
 * Include at the bottom of every page:
 *   include('php/footer.php');
 */
?>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-top">

        <!-- Brand column -->
        <div class="footer-brand">
            <div class="logo">Book<span>Vault</span></div>
            <p>Your trusted online destination for books of every genre. Millions of titles, unbeatable prices, delivered fast.</p>
        </div>

        <!-- Quick Links -->
        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="books.php">All Books</a></li>
                <li><a href="cart.php">My Cart</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            </ul>
        </div>

                <!-- Categories -->
        <div class="footer-col">
            <h4>Categories</h4>
            <ul>
                <li><a href="books.php?category=English Story Books">English Story Books</a></li>
                <li><a href="books.php?category=Motivational and Positive Thinking">Motivational</a></li>
                <li><a href="books.php?category=Engineering Books">Engineering Books</a></li>
                <li><a href="books.php?category=Programming and Technology">Programming &amp; Tech</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="footer-col">
            <h4>Contact Us</h4>
            <ul>
                <li><a href="#">📧 support@bookvault.com</a></li>
                <li><a href="#">📞 1-800-BOOKS-99</a></li>
                <li><a href="#">📍 123 Library Lane, Booktown</a></li>
                <li><a href="#">🕐 Mon–Fri 9AM–6PM</a></li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© <?php echo date('Y'); ?> BookVault Online Store — Built with PHP, HTML, CSS &amp; XML | Mini Project</p>
    </div>
</footer>
<!-- ===== END FOOTER ===== -->

</body>
</html>
