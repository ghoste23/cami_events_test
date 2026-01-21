<?php include 'includes/header.php'; 

$selected_event_id = isset($_GET['event']) ? $_GET['event'] : '';
$event_name = "Sélectionnez un événement";
if($selected_event_id == 1) $event_name = "Gala de la Saint-Valentin"; // Simple mock check
// In real app, fetch from DB
?>

<section style="
    padding: 3rem 0;
    min-height: 80vh;
    display: flex; 
    align-items: center;
    background: url('assets/images/hero-bg.jpg') no-repeat center center;
    background-size: cover;
    position: relative;
">
    <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(10,10,15,0.9);"></div>

    <div class="container" style="position: relative; z-index: 1;">
        <div style="
            max-width: 600px; 
            margin: 0 auto; 
            background: var(--color-bg-panel); 
            padding: 3rem; 
            border-radius: 8px; 
            border: 1px solid var(--color-border);
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        ">
            <h2 style="text-align: center; margin-bottom: 2rem;">Réservation</h2>
            
            <form action="process_booking.php" method="POST">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--color-text-dim);">Événement</label>
                    <select name="event" style="
                        width: 100%; 
                        padding: 1rem; 
                        background: rgba(255,255,255,0.05); 
                        border: 1px solid var(--color-border); 
                        color: white; 
                        border-radius: 4px;
                    ">
                        <option value="">Choisir...</option>
                        <option value="1" <?php if($selected_event_id == 1) echo 'selected'; ?>>Gala de la Saint-Valentin</option>
                        <option value="2" <?php if($selected_event_id == 2) echo 'selected'; ?>>Neon Night Party</option>
                        <option value="3" <?php if($selected_event_id == 3) echo 'selected'; ?>>Soirée Masquée</option>
                        <option value="4" <?php if($selected_event_id == 4) echo 'selected'; ?>>Summer Rooftop</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--color-text-dim);">Prénom</label>
                        <input type="text" name="first_name" placeholder="Jean" style="
                            width: 100%; padding: 1rem; background: rgba(255,255,255,0.05); 
                            border: 1px solid var(--color-border); color: white; border-radius: 4px;
                        ">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--color-text-dim);">Nom</label>
                        <input type="text" name="last_name" placeholder="Dupont" style="
                            width: 100%; padding: 1rem; background: rgba(255,255,255,0.05); 
                            border: 1px solid var(--color-border); color: white; border-radius: 4px;
                        ">
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--color-text-dim);">Email</label>
                    <input type="email" name="email" placeholder="jean.dupont@email.com" style="
                        width: 100%; padding: 1rem; background: rgba(255,255,255,0.05); 
                        border: 1px solid var(--color-border); color: white; border-radius: 4px;
                    ">
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--color-text-dim);">Nombre de billets</label>
                    <input type="number" name="tickets" min="1" value="1" style="
                        width: 100%; padding: 1rem; background: rgba(255,255,255,0.05); 
                        border: 1px solid var(--color-border); color: white; border-radius: 4px;
                    ">
                </div>

                <!-- CCP Payment Section -->
                <div style="margin-bottom: 2rem; padding: 1.5rem; background: rgba(212, 175, 55, 0.05); border: 1px dashed var(--color-primary-gold); border-radius: 4px;">
                    <h3 style="font-size: 1.2rem; color: var(--color-primary-gold); margin-bottom: 1rem;">Paiement CCP Poste Algérie</h3>
                    <p style="margin-bottom: 1rem; font-size: 0.9rem; color: var(--color-text-dim);">Veuillez effectuer le virement vers le compte suivant :</p>
                    <div style="font-family: monospace; font-size: 1.1rem; margin-bottom: 1.5rem;">
                        <div><strong>CCP :</strong> 12345678</div>
                        <div><strong>Clé :</strong> 99</div>
                        <div><strong>Titulaire :</strong> Cami Events</div>
                    </div>
                    
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--color-text-dim);">Numéro de Reçu / Virement</label>
                    <input type="text" name="payment_ref" required placeholder="Ex: 87459120" style="
                        width: 100%; padding: 1rem; background: rgba(255,255,255,0.05); 
                        border: 1px solid var(--color-border); color: white; border-radius: 4px;
                    ">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Confirmer la réservation</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
