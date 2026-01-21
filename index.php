<?php 
include 'includes/header.php'; 
include 'includes/db.php';

// Fetch the featured event (or fallback to oldest if none is featured)
$stmt = $pdo->query("SELECT * FROM events WHERE is_featured = 1 LIMIT 1");
$featured = $stmt->fetch();

// Fallback to oldest event if no featured event is set
if (!$featured) {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY created_at ASC LIMIT 1");
    $featured = $stmt->fetch();
}
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg" style="
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: radial-gradient(circle at center, rgba(160, 32, 240, 0.2), rgba(10, 10, 15, 0.8)), url('assets/images/hero-bg.jpg'); /* Placeholder */
        background-size: cover;
        background-position: center;
        z-index: -1;
    "></div>
    
    <div class="container reveal" style="position: relative; z-index: 1; text-align: center;">
        <h2 style="font-size: 1.5rem; letter-spacing: 3px; color: var(--color-primary-gold); margin-bottom: 1rem; text-transform: uppercase;">L'art de la fête</h2>
        <h1 style="font-size: clamp(3rem, 8vw, 6rem); margin-bottom: 2rem; text-shadow: 0 0 30px rgba(0,0,0,0.8);">
            Vivez l'Inoubliable<br>
            <span style="color: transparent; -webkit-text-stroke: 1px var(--color-text-light); text-shadow: 0 0 15px rgba(255,255,255,0.2);">Cami Events</span>
        </h1>
        <p style="font-size: 1.2rem; max-width: 600px; margin: 0 auto 3rem; color: var(--color-text-dim);">
            Des soirées exclusives, des galas prestigieux et des moments magiques. Réservez votre place pour l'expérience ultime.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <a href="events.php" class="btn btn-primary">Voir les événements</a>
            <a href="#newsletter" class="btn btn-neon">S'inscrire</a>
        </div>
    </div>
</section>

<!-- Next Event Section -->
<section style="padding: var(--spacing-xl) 0; background: var(--color-bg-dark);">
    <div class="container reveal">
        <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: var(--spacing-lg);">
            <div>
                <h2 style="margin-bottom: 0.5rem;">Prochain Événement</h2>
                <p style="color: var(--color-text-dim);">Ne manquez pas notre prochaine grande soirée.</p>
            </div>
            <a href="events.php" style="color: var(--color-primary-gold); font-weight: 600; font-size: 1.1rem;">Tout voir &rarr;</a>
        </div>

        <!-- Featured Card -->
        <div class="event-card-featured" style="
            display: grid; 
            grid-template-columns: 1.5fr 1fr; 
            gap: 2rem; 
            background: var(--color-bg-panel); 
            border: 1px solid var(--color-border);
            border-radius: 4px;
            overflow: hidden;
            transition: transform 0.3s ease;
        ">
            <div style="
                background: #14141c; 
                min-height: 450px;
                display: flex; align-items: center; justify-content: center;
                position: relative;
                overflow: hidden;
            ">
                <?php 
                $f_media = $featured['image_url'];
                $f_ext = pathinfo($f_media, PATHINFO_EXTENSION);
                if (strtolower($f_ext) === 'mp4'): ?>
                    <video src="<?php echo (strpos($f_media, '://') === false) ? 'assets/images/' . $f_media : $f_media; ?>" autoplay muted loop playsinline style="width: 100%; height: 100%; object-fit: cover; transform: scale(1.05);"></video>
                <?php else: ?>
                    <img src="<?php echo (strpos($f_media, '://') === false) ? 'assets/images/' . $f_media : $f_media; ?>" alt="<?php echo $featured['title']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                <?php endif; ?>
            </div>
            <div style="padding: 3rem; display: flex; flex-direction: column; justify-content: center;">
                <span style="color: var(--color-accent-neon); font-weight: 700; letter-spacing: 1px; margin-bottom: 1rem;"><?php echo $featured['date_val']; ?></span>
                <h3 style="font-size: 2.5rem; margin-bottom: 1.5rem;"><?php echo $featured['title']; ?></h3>
                <p style="color: var(--color-text-dim); margin-bottom: 2rem;">
                    <?php echo $featured['description']; ?>
                </p>
                
                <div style="display: flex; gap: 2rem; margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--color-border);">
                    <div>
                        <span style="display: block; color: var(--color-text-dim); font-size: 0.9rem;">Date & Heure</span>
                        <strong style="font-size: 1.1rem;"><?php echo $featured['date_val']; ?> | <?php echo $featured['time_val']; ?></strong>
                    </div>
                    <div>
                        <span style="display: block; color: var(--color-text-dim); font-size: 0.9rem;">Lieu</span>
                        <strong style="font-size: 1.1rem;"><?php echo $featured['location']; ?></strong>
                    </div>
                    <div>
                        <span style="display: block; color: var(--color-text-dim); font-size: 0.9rem;">Prix</span>
                        <strong style="font-size: 1.1rem; color: var(--color-primary-gold);"><?php echo $featured['price']; ?> DZ</strong>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
</section>

<!-- Values / Features -->
<section style="padding: var(--spacing-xl) 0; border-top: 1px solid var(--color-border);">
    <div class="container reveal">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; text-align: center;">
            <div>
                <div style="font-size: 3rem; color: var(--color-primary-gold); margin-bottom: 1rem;">✦</div>
                <h3 style="font-size: 1.5rem;">Lieux Exclusifs</h3>
                <p style="color: var(--color-text-dim);">Accédez aux adresses les plus select et secrètes de la ville pour vos soirées.</p>
            </div>
            <div>
                <div style="font-size: 3rem; color: var(--color-accent-neon); margin-bottom: 1rem;">★</div>
                <h3 style="font-size: 1.5rem;">Ambiance Garantie</h3>
                <p style="color: var(--color-text-dim);">Les meilleurs DJs et artistes pour une expérience sonore et visuelle immersive.</p>
            </div>
            <div>
                <div style="font-size: 3rem; color: var(--color-primary-gold); margin-bottom: 1rem;">♛</div>
                <h3 style="font-size: 1.5rem;">Service VIP</h3>
                <p style="color: var(--color-text-dim);">Un accueil personnalisé et des services haut de gamme pour nos invités privilégiés.</p>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter CTA -->
<section id="newsletter" style="padding: var(--spacing-xl) 0; background: linear-gradient(rgba(10,10,15,0.9), rgba(10,10,15,0.9)); text-align: center;">
    <div class="container">
        <h2 style="margin-bottom: 1rem;">Restez Informé</h2>
        <p style="color: var(--color-text-dim); margin-bottom: 2rem;">Inscrivez-vous pour recevoir les invitations aux ventes privées.</p>
        <form style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
            <input type="email" placeholder="Votre email" style="
                padding: 1rem 1.5rem; 
                background: rgba(255,255,255,0.05); 
                border: 1px solid var(--color-border); 
                color: white; 
                border-radius: 4px;
                min-width: 300px;
                font-family: var(--font-body);
            ">
            <button type="submit" class="btn btn-neon">Je m'inscris</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
