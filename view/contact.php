<?php include '../header.php'; ?>

<main>
    <section id="contact">
        <h2>Contactez-nous</h2>
        <p>Une question sur le tourisme en train ? Nous sommes là pour vous aider !</p>
        
        <div class="contact-content">
            <div class="contact-info">
                <h3>Nous contacter</h3>
                <div class="contact-methods">
                    <div class="contact-method">
                        <strong>📧 Email :</strong>
                        <span>contact@dailybase.fr</span>
                    </div>
                    <div class="contact-method">
                        <strong>📞 Téléphone :</strong>
                        <span>01 23 45 67 89</span>
                    </div>
                    <div class="contact-method">
                        <strong>📍 Adresse :</strong>
                        <span>123 Avenue du Rail<br>75001 Paris, France</span>
                    </div>
                    <div class="contact-method">
                        <strong>🕒 Horaires :</strong>
                        <span>Lun - Ven : 9h - 18h<br>Sam : 10h - 16h</span>
                    </div>
                </div>
                
                <div class="social-links">
                    <h4>Suivez-nous</h4>
                    <div class="social-icons">
                        <a href="#" class="social-icon" title="Facebook">📘</a>
                        <a href="#" class="social-icon" title="Twitter">🐦</a>
                        <a href="#" class="social-icon" title="Instagram">📷</a>
                        <a href="#" class="social-icon" title="LinkedIn">💼</a>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <h3>Envoyez-nous un message</h3>
                <form id="contact-form">
                    <div class="form-group">
                        <label for="name">Nom complet :</label>
                        <input type="text" id="name" name="name" placeholder="Votre nom et prénom" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Adresse email :</label>
                        <input type="email" id="email" name="email" placeholder="votre@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Sujet :</label>
                        <select id="subject" name="subject" required>
                            <option value="">Sélectionnez un sujet</option>
                            <option value="question">Question générale</option>
                            <option value="reservation">Réservation</option>
                            <option value="technique">Problème technique</option>
                            <option value="partenariat">Partenariat</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Message :</label>
                        <textarea id="message" name="message" rows="5" placeholder="Décrivez votre demande en détail..." required></textarea>
                    </div>
                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="newsletter" name="newsletter">
                            <span class="checkmark"></span>
                            Je souhaite recevoir la newsletter DailyBase
                        </label>
                    </div>
                    <button type="submit" class="submit-btn">
                        <span>Envoyer le message</span>
                        <span class="btn-icon">🚀</span>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Section FAQ rapide -->
        <div class="faq-section">
            <h3>Questions fréquentes</h3>
            <div class="faq-grid">
                <div class="faq-item">
                    <h4>Comment réserver un billet ?</h4>
                    <p>Utilisez notre comparateur de prix pour trouver les meilleures offres et réserver directement en ligne.</p>
                </div>
                <div class="faq-item">
                    <h4>Puis-je annuler ma réservation ?</h4>
                    <p>Oui, selon les conditions de votre billet, vous pouvez annuler jusqu'à 24h avant le départ.</p>
                </div>
                <div class="faq-item">
                    <h4>Y a-t-il des réductions disponibles ?</h4>
                    <p>Nous proposons des tarifs réduits pour les étudiants, seniors et familles nombreuses.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../footer.php'; ?>

<script>
// Animation du formulaire
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contact-form');
    const inputs = form.querySelectorAll('input, textarea, select');
    
    // Animation des champs au focus
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });
    
    // Animation du bouton submit
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = this.querySelector('.submit-btn');
        const originalText = btn.innerHTML;
        
        btn.innerHTML = '<span>Envoi en cours...</span><span class="btn-icon">⏳</span>';
        btn.disabled = true;
        
        // Simulation d'envoi
        setTimeout(() => {
            btn.innerHTML = '<span>Message envoyé !</span><span class="btn-icon">✅</span>';
            btn.style.background = 'linear-gradient(135deg, #4ade80 0%, #22c55e 100%)';
            
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                btn.style.background = '';
                form.reset();
            }, 2000);
        }, 1500);
    });
    
    // Animation des icônes sociales
    const socialIcons = document.querySelectorAll('.social-icon');
    socialIcons.forEach(icon => {
        icon.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.2) rotate(10deg)';
        });
        
        icon.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1) rotate(0deg)';
        });
    });
});
</script>
