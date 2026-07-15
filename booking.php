<?php 
session_start();
include 'config/db.php';
include 'includes/header.php'; 

// Fetch active menu items for selection
$menu_items = [];
$has_jollof = false;
$has_waakye = false;
$has_buffet = false;

$query = "SELECT item_id, name, price, category FROM menu_items ORDER BY name ASC";
$result = $conn->query($query);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $menu_items[] = $row;
        if (stripos($row['name'], 'Jollof') !== false) $has_jollof = true;
        if (stripos($row['name'], 'Waakye') !== false) $has_waakye = true;
        if (stripos($row['name'], 'Buffet') !== false) $has_buffet = true;
    }
}

// Append signature defaults if they are not in the database
if (!$has_jollof) {
    $menu_items[] = [
        'item_id' => 991,
        'name' => 'Jollof Feast Package',
        'price' => 75.00,
        'category' => 'Event Packages'
    ];
}
if (!$has_waakye) {
    $menu_items[] = [
        'item_id' => 992,
        'name' => 'Royal Waakye Assortment',
        'price' => 85.00,
        'category' => 'Local Dishes'
    ];
}
if (!$has_buffet) {
    $menu_items[] = [
        'item_id' => 993,
        'name' => 'Executive Buffet',
        'price' => 180.00,
        'category' => 'Event Packages'
    ];
}
?>

<div class="glass-container" style="width: 100%; max-width: 600px; margin: 0 auto;">
    <h2 style="margin-bottom: 1rem; text-align: center;">Food Order & Service Booking Form</h2>
    
    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-<?php echo $_SESSION['msg']['type']; ?>">
            <?php echo $_SESSION['msg']['text']; unset($_SESSION['msg']); ?>
        </div>
    <?php endif; ?>

    <form action="submit-handler.php" method="POST">
        <input type="hidden" name="action" value="book_service">
        
        <div class="form-group">
            <label for="customer_name">Full Name</label>
            <input type="text" id="customer_name" name="customer_name" class="glass-input" required>
        </div>
        
        <div class="form-group">
            <label for="customer_email">Email Address</label>
            <input type="email" id="customer_email" name="customer_email" class="glass-input" required>
        </div>
        
        <div class="form-group">
            <label for="customer_phone">Phone Number</label>
            <input type="tel" id="customer_phone" name="customer_phone" class="glass-input" placeholder="e.g. +233..." required>
        </div>
        
        <div class="form-group">
            <label for="event_date">Event Date Schedule</label>
            <input type="date" id="event_date" name="event_date" class="glass-input" required>
        </div>

        <div class="form-group">
            <label for="menu_package">Select Base Catering Package</label>
            <select id="menu_package" name="menu_package" class="glass-input" style="background: #1e1b4b; color: white;" required>
                <option value="" data-price="0">-- Choose a Package --</option>
                <?php foreach($menu_items as $item): ?>
                    <option value="<?php echo htmlspecialchars($item['name']); ?>" data-price="<?php echo $item['price']; ?>">
                        <?php echo htmlspecialchars($item['name']); ?> (GH₵ <?php echo number_format($item['price'], 2); ?> / <?php echo ($item['category'] == 'Event Packages') ? 'Guest' : 'Plate'; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="guest_count">Estimated Guest/Plate Count</label>
            <input type="number" id="guest_count" name="guest_count" class="glass-input" value="20" min="5" required>
        </div>
        
        <div class="form-group">
            <label for="package_details">Describe Food Order Details & Guest Count</label>
            <textarea id="package_details" name="package_details" class="glass-input" rows="4" placeholder="Mention preferred dishes, beverage requests, layout choices..." required></textarea>
        </div>

        <div id="price_estimator" class="glass-container" style="padding: 1rem; margin-bottom: 1.5rem; border: 1px solid var(--accent-color); background: rgba(255, 183, 3, 0.05); text-align: center;">
            <span style="font-size: 0.9rem; color: #cbd5e1;">Estimated Total Investment:</span>
            <div style="font-size: 1.8rem; color: var(--accent-color); font-weight: bold; margin-top: 0.2rem;">GH₵ <span id="estimated_price">0.00</span></div>
        </div>
        
        <button type="submit" class="glass-btn">Submit Booking Request</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const packageSelect = document.getElementById('menu_package');
    const guestInput = document.getElementById('guest_count');
    const estimatedPriceText = document.getElementById('estimated_price');
    const packageDetailsText = document.getElementById('package_details');

    function calculateEstimate() {
        const selectedOption = packageSelect.options[packageSelect.selectedIndex];
        const pricePerUnit = parseFloat(selectedOption.getAttribute('data-price')) || 0;
        const count = parseInt(guestInput.value) || 0;
        
        const total = pricePerUnit * count;
        estimatedPriceText.textContent = total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        
        if (selectedOption.value) {
            const labelText = selectedOption.text.split(' (')[0];
            const textValue = `Package Selected: ${labelText}\nGuest Count: ${count}\nBase Pricing: GH₵ ${pricePerUnit.toFixed(2)} per unit\nEstimated Total: GH₵ ${total.toFixed(2)}\n\nSpecial instructions/requests (add here): `;
            packageDetailsText.value = textValue;
        } else {
            packageDetailsText.value = '';
        }
    }

    packageSelect.addEventListener('change', calculateEstimate);
    guestInput.addEventListener('input', calculateEstimate);
});
</script>

<?php include 'includes/footer.php'; ?>