<?php 
include 'includes/header.php'; 
include 'includes/db.php';

// Fetch Events from MySQL
$stmt = $pdo->query("SELECT * FROM events ORDER BY created_at ASC");
$events = $stmt->fetchAll();
?>

<section class="page-header" style="
    padding: 3rem 0;
    background: linear-gradient(to bottom, #0a0a0f, #14141c);
    text-align: center;
">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 1rem;">Nos Événements</h1>
        <p style="color: var(--color-text-dim); max-width: 600px; margin: 0 auto;">
            Découvrez le calendrier de nos prochaines soirées d'exception.
        </p>
    </div>
</section>

<section style="padding: 5rem 0; background: var(--color-bg-dark);">
    <div class="container">
        
        <!-- Filter/Sort (Visual only for now) -->
        <div style="margin-bottom: 3rem; display: flex; gap: 1rem; flex-wrap: wrap;">
            <button class="btn btn-primary" style="padding: 0.5rem 1.5rem; font-size: 0.9rem;">Tous</button>
            <button class="btn" style="padding: 0.5rem 1.5rem; font-size: 0.9rem; border-color: var(--color-border); color: var(--color-text-dim);">Galas</button>
            <button class="btn" style="padding: 0.5rem 1.5rem; font-size: 0.9rem; border-color: var(--color-border); color: var(--color-text-dim);">Clubbing</button>
             <button class="btn" style="padding: 0.5rem 1.5rem; font-size: 0.9rem; border-color: var(--color-border); color: var(--color-text-dim);">Exclusif</button>
        </div>

        <div style="
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
        ">
            <?php foreach($events as $event): ?>
            
            <div class="event-card reveal" style="
                background: var(--color-bg-panel);
                border: 1px solid var(--color-border);
                border-radius: 8px;
                overflow: hidden;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            " onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.5)'" 
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                
                <div style="height: 437px; background: #2a2a35; position: relative; overflow: hidden;">
                    <?php 
                    $media = $event['image_url'];
                    $ext = pathinfo($media, PATHINFO_EXTENSION);
                    if (strtolower($ext) === 'mp4'): ?>
                        <video src="<?php echo (strpos($media, '://') === false) ? 'assets/images/' . $media : $media; ?>" autoplay muted loop playsinline style="width: 100%; height: 100%; object-fit: cover; transform: scale(1.02);"></video>
                    <?php else: ?>
                        <img src="<?php echo (strpos($media, '://') === false) ? 'assets/images/' . $media : $media; ?>" alt="<?php echo $event['title']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php endif; ?>
                    
                    <div style="position: absolute; top: 1rem; right: 1rem; background: var(--color-primary-gold); color:black; padding: 0.2rem 0.8rem; font-weight: 700; font-size:0.8rem; border-radius: 4px; z-index: 2;">
                        <?php echo $event['tag']; ?>
                    </div>
                </div>

                <div style="padding: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--color-primary-gold);">
                        <span>🗓️ <?php echo $event['date_val']; ?></span>
                        <span>⏰ <?php echo $event['time_val']; ?></span>
                    </div>
                    
                    <h3 style="font-size: 1.5rem; margin-bottom: 1rem;"><?php echo $event['title']; ?></h3>
                    
                    <p style="color: var(--color-text-dim); margin-bottom: 1.5rem; font-size: 0.95rem;">
                        📍 <?php echo $event['location']; ?>
                    </p>

                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--color-border); padding-top: 1rem;">
                        <span style="font-size: 1.2rem; font-weight: 700;"><?php echo $event['price']; ?> DZ</span>
                    </div>
                </div>

            </div>

            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
