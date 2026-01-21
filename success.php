<?php include 'includes/header.php'; ?>

<section style="
    padding: 3rem 0;
    min-height: 80vh;
    display: flex; 
    align-items: center;
    background: url('assets/images/hero-bg.jpg') no-repeat center center;
    background-size: cover;
    position: relative;
    text-align: center;
">
    <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(10, 10, 15, 0.9);"></div>

    <div class="container" style="position: relative; z-index: 1;">
        <div style="
            max-width: 600px; 
            margin: 0 auto; 
            background: var(--color-bg-panel); 
            padding: 4rem 2rem; 
            border-radius: 8px; 
            border: 1px solid var(--color-primary-gold);
            box-shadow: var(--shadow-gold);
        ">
            <div style="font-size: 4rem; color: var(--color-primary-gold); margin-bottom: 1.5rem;">&#10003;</div>
            <h2 style="margin-bottom: 1.5rem;">Réservation Reçue !</h2>
            
            <p style="color: var(--color-text-light); font-size: 1.2rem; margin-bottom: 2rem;">
                Merci. Votre demande de réservation a bien été enregistrée.
            </p>

            <div style="background: rgba(255,255,255,0.05); padding: 1.5rem; border-radius: 4px; margin-bottom: 2rem; text-align: left;">
                <h4 style="color: var(--color-primary-gold); margin-bottom: 0.5rem;">Validation du paiement</h4>
                <p style="color: var(--color-text-dim); font-size: 0.95rem;">
                    Nous vérifions actuellement votre numéro de reçu CCP. <br>
                    Une fois validé, vous recevrez votre billet électronique par email sous 24h.
                </p>
                <div style="margin-top: 1rem; font-size: 0.9rem; color: var(--color-text-dim);">
                    <em>Important : Si vous n'avez pas encore envoyé la photo du reçu, merci de l'envoyer à <strong>contact@camievents.dz</strong> avec votre nom.</em>
                </div>
            </div>

            <a href="index.php" class="btn btn-primary">Retour à l'accueil</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
