<?php 
session_start();
include 'includes/header.php'; 
?>

<h2 style="margin-bottom: 2rem; text-align: center;">Get in Touch With Us</h2>

<div style="display: flex; flex-wrap: wrap; gap: 2rem; width: 100%; max-width: 1100px; margin: 0 auto;">
    
    <div class="glass-container" style="flex: 1; min-width: 300px;">
        <h3>Contact Specifications</h3>
        <p style="margin: 1rem 0; color: #cbd5e1; line-height: 1.6;">
            <strong>Headquarters Location:</strong> Barnes Road, Accra Technical University Campus, Accra, Ghana.<br><br>
            <strong>Hotline Lines:</strong> +233 (0) 24 123 4567<br>
            <strong>Official Mailbox:</strong> support@adehye.local
        </p>
        
        <div style="width: 100%; height: 220px; border-radius: 8px; overflow: hidden; margin-top: 1.5rem; border: 1px solid var(--glass-border);">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3971.0189736853243!2d-0.2076063!3d5.5560942!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1fdf909618b746c1%3A0x600b6d2e61c77f0c!2sAccra%20Technical%20University!5e0!3m2!1sen!2sgh!4v1700000000000!5m2!1sen!2sgh" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>

    <div class="glass-container" style="flex: 1.2; min-width: 320px;">
        <h3>Send an Enquiry Message</h3>
        
        <?php if(isset($_SESSION['msg'])): ?>
            <div class="alert alert-<?php echo $_SESSION['msg']['type']; ?>">
                <?php echo $_SESSION['msg']['text']; unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>

        <form action="submit-handler.php" method="POST" style="margin-top: 1rem;">
            <input type="hidden" name="action" value="send_enquiry">
            
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="glass-input" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="glass-input" required>
            </div>
            
            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" class="glass-input">
            </div>
            
            <div class="form-group">
                <label for="message">Your Message</label>
                <textarea id="message" name="message" class="glass-input" rows="4" required></textarea>
            </div>
            
            <button type="submit" class="glass-btn">Dispatch Message</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>