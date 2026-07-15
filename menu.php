<?php 
include 'config/db.php'; 
include 'includes/header.php'; 

// Fetch menu elements stored in system tables
$menu_items = [];
$has_jollof = false;
$has_waakye = false;
$has_buffet = false;

$query = "SELECT * FROM menu_items ORDER BY category DESC";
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
        'name' => 'Jollof Feast Package',
        'description' => 'Premium smoky Ghanaian Jollof, roasted chicken chunks, fried plantain slices, and crisp vegetable salad mix.',
        'price' => 75.00,
        'category' => 'Event Packages',
        'image_path' => 'assets/images/jollof.png'
    ];
}
if (!$has_waakye) {
    $menu_items[] = [
        'name' => 'Royal Waakye Assortment',
        'description' => 'Traditional Waakye served with spiced shito sauce, hot tomato gravy, talia, wele extra, boiled egg, and beef.',
        'price' => 85.00,
        'category' => 'Local Dishes',
        'image_path' => 'assets/images/waakye.jpg'
    ];
}
if (!$has_buffet) {
    $menu_items[] = [
        'name' => 'Executive Buffet',
        'description' => 'Complete luxury setup offering an elite choice of 3 main courses, assorted proteins, customized dynamic juice bars.',
        'price' => 180.00,
        'category' => 'Event Packages',
        'image_path' => 'assets/images/buffet.jpg'
    ];
}
?>

<style>
.tab-btn:hover {
    border-color: var(--accent-color) !important;
    color: var(--accent-color) !important;
    transform: translateY(-1px);
}
.tab-btn.active {
    border-color: var(--accent-color) !important;
    box-shadow: 0 0 10px rgba(27, 77, 62, 0.15);
}
</style>

<h2 style="margin-bottom: 1rem; text-align: center; color: var(--text-primary);">Our Signature Food Menu & Catering Packages</h2>
<p style="text-align: center; color: var(--text-secondary); max-width: 600px; margin: 0 auto 2.5rem auto;">Select from our premium array of local delicacies and full event packages designed to delight large gatherings.</p>

<div class="category-tabs" style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 2.5rem; width: 100%;">
    <button class="tab-btn active" data-filter="all" style="background: var(--accent-color); border: 1px solid var(--accent-color); border-radius: 8px; color: #fff; padding: 0.6rem 1.2rem; cursor: pointer; transition: all 0.3s ease; font-weight: 500;">All Items</button>
    <button class="tab-btn" data-filter="Local Dishes" style="background: transparent; border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-secondary); padding: 0.6rem 1.2rem; cursor: pointer; transition: all 0.3s ease; font-weight: 500;">Local Dishes</button>
    <button class="tab-btn" data-filter="Continental Delicacies" style="background: transparent; border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-secondary); padding: 0.6rem 1.2rem; cursor: pointer; transition: all 0.3s ease; font-weight: 500;">Continental Delicacies</button>
    <button class="tab-btn" data-filter="Pastries & Desserts" style="background: transparent; border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-secondary); padding: 0.6rem 1.2rem; cursor: pointer; transition: all 0.3s ease; font-weight: 500;">Pastries & Desserts</button>
    <button class="tab-btn" data-filter="Event Packages" style="background: transparent; border: 1px solid var(--glass-border); border-radius: 8px; color: var(--text-secondary); padding: 0.6rem 1.2rem; cursor: pointer; transition: all 0.3s ease; font-weight: 500;">Event Packages</button>
</div>

<div class="menu-grid">
    <?php foreach($menu_items as $row): ?>
        <div class="glass-container menu-card" data-category="<?php echo htmlspecialchars($row['category']); ?>">
            <?php if (!empty($row['image_path'])): ?>
                <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" style="width: 100%; border-radius: 8px; margin-bottom: 0.8rem; height: 180px; object-fit: cover; border: 1px solid var(--glass-border);">
            <?php endif; ?>
            <div>
                <span style="font-size: 0.8rem; text-transform: uppercase; color: var(--accent-color); font-weight: bold;"><?php echo htmlspecialchars($row['category']); ?></span>
                <h3 style="margin-top: 0.5rem; color: var(--text-primary);"><?php echo htmlspecialchars($row['name']); ?></h3>
                <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 0.5rem; line-height: 1.5;"><?php echo htmlspecialchars($row['description']); ?></p>
            </div>
            <div class="price">GH₵ <?php echo number_format($row['price'], 2); ?></div>
        </div>
    <?php endforeach; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const menuCards = document.querySelectorAll('.menu-card');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Reset all buttons
            tabButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.style.background = 'transparent';
                btn.style.color = 'var(--text-secondary)';
                btn.style.borderColor = 'var(--glass-border)';
            });

            // Set active state
            button.classList.add('active');
            button.style.background = 'var(--accent-color)';
            button.style.color = '#fff';
            button.style.borderColor = 'var(--accent-color)';

            const filter = button.getAttribute('data-filter');

            menuCards.forEach(card => {
                const category = card.getAttribute('data-category');
                if (filter === 'all' || category === filter) {
                    card.style.display = 'flex';
                    card.style.opacity = '0';
                    setTimeout(() => {
                        card.style.transition = 'opacity 0.3s ease';
                        card.style.opacity = '1';
                    }, 50);
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>