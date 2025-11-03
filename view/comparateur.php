<?php include '../header.php'; ?>

<main>
    <section id="comparateur">
        <div class="container">
            <h1>Comparateur d'Impact CO₂</h1>
            <p class="intro">Comparez l'impact environnemental de vos déplacements et découvrez les alternatives les plus écologiques.</p>
            
            <div class="comparator-content">
                <div class="comparator-info">
                    <h2>🌱 Pourquoi Comparer ?</h2>
                    <p>Chaque mode de transport a un impact différent sur l'environnement. Utilisez notre outil pour faire des choix éclairés et réduire votre empreinte carbone.</p>
                    
                    <div class="info-cards">
                        <div class="info-card">
                            <span class="icon">🚄</span>
                            <h3>Train</h3>
                            <p>Le mode de transport le plus écologique pour les longues distances</p>
                        </div>
                        <div class="info-card">
                            <span class="icon">🚗</span>
                            <h3>Voiture</h3>
                            <p>Impact variable selon le nombre de passagers et le type de véhicule</p>
                        </div>
                        <div class="info-card">
                            <span class="icon">✈️</span>
                            <h3>Avion</h3>
                            <p>Le plus polluant, à éviter pour les courtes distances</p>
                        </div>
                    </div>
                </div>
                
                <div class="co2-visualization">
                    <div class="visualization-header">
                        <h3>📊 Visualisation de l'impact CO₂</h3>
                        <p>Comparez l'impact environnemental de vos déplacements avec ce graphique interactif :</p>
                    </div>
                    <div class="impact-co2-container">
                        <script name="impact-co2" src="https://impactco2.fr/iframe.js" data-type="transport" data-search="?theme=default&language=fr&km=10&defaultMode=list"></script>
                    </div>
                </div>
                
                <div class="comparator-actions">
                    <h3>💡 Conseils pour Réduire votre Impact</h3>
                    <div class="tips-grid">
                        <div class="tip-card">
                            <span class="tip-icon">🚄</span>
                            <h4>Privilégiez le Train</h4>
                            <p>Pour les distances moyennes et longues, le train est souvent la meilleure option écologique.</p>
                        </div>
                        <div class="tip-card">
                            <span class="tip-icon">🚌</span>
                            <h4>Utilisez les Transports en Commun</h4>
                            <p>En ville, les transports en commun sont plus efficaces que la voiture individuelle.</p>
                        </div>
                        <div class="tip-card">
                            <span class="tip-icon">🚲</span>
                            <h4>Vélo et Marche</h4>
                            <p>Pour les courtes distances, rien ne vaut la marche ou le vélo !</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../footer.php'; ?>