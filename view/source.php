<?php include '../header.php'; ?>

<main>
    <section id="sources">
        <div class="container">
            <h1>Sources de Données</h1>
            <p class="intro">Découvrez les principales sources de données utilisées pour alimenter DailyBase et enrichir votre expérience de voyage en train.</p>
            
            <div class="sources-grid">
                <!-- APIs de Transport -->
                <div class="source-category">
                    <h2>🚄 APIs de Transport</h2>
                    <div class="source-cards">
                        <div class="source-card">
                            <div class="source-header">
                                <h3>SNCF Open Data</h3>
                                <span class="source-type">API Officielle</span>
                            </div>
                            <p>Ressources & console pour les données SNCF</p>
                            <a href="https://ressources.data.sncf.com" target="_blank" class="source-link">
                                <span>ressources.data.sncf.com</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                        
                        <div class="source-card">
                            <div class="source-header">
                                <h3>SNCF Dataset</h3>
                                <span class="source-type">Données</span>
                            </div>
                            <p>API théorique et temps réel</p>
                            <a href="https://ressources.data.sncf.com" target="_blank" class="source-link">
                                <span>ressources.data.sncf.com</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                        
                        <div class="source-card">
                            <div class="source-header">
                                <h3>Navitia</h3>
                                <span class="source-type">API</span>
                            </div>
                            <p>Documentation et guide de démarrage</p>
                            <a href="https://doc.navitia.io" target="_blank" class="source-link">
                                <span>doc.navitia.io</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Données Européennes -->
                <div class="source-category">
                    <h2>🌍 Données Européennes</h2>
                    <div class="source-cards">
                        <div class="source-card">
                            <div class="source-header">
                                <h3>European Transport Feeds</h3>
                                <span class="source-type">GTFS</span>
                            </div>
                            <p>Index de données de transport public européen</p>
                            <a href="#" target="_blank" class="source-link">
                                <span>Données de transport public européen</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                        
                        <div class="source-card">
                            <div class="source-header">
                                <h3>GTFS Listing</h3>
                                <span class="source-type">Data.europa</span>
                            </div>
                            <p>Feeds GTFS sur la plateforme européenne</p>
                            <a href="https://data.europa.eu" target="_blank" class="source-link">
                                <span>Data.europa.eu</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- APIs de Transport Alternatif -->
                <div class="source-category">
                    <h2>🚌 Transport Alternatif</h2>
                    <div class="source-cards">
                        <div class="source-card">
                            <div class="source-header">
                                <h3>FlixBus Developer</h3>
                                <span class="source-type">API</span>
                            </div>
                            <p>Endpoints & wrappers pour FlixBus</p>
                            <a href="https://developer.api.flixbus.com" target="_blank" class="source-link">
                                <span>developer.api.flixbus.com</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                        
                        <div class="source-card">
                            <div class="source-header">
                                <h3>BlaBlaCar API</h3>
                                <span class="source-type">API</span>
                            </div>
                            <p>Documentation API BlaBlaCar</p>
                            <a href="#" target="_blank" class="source-link">
                                <span>BlaBlaCar Support</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- APIs Aériennes -->
                <div class="source-category">
                    <h2>✈️ Transport Aérien</h2>
                    <div class="source-cards">
                        <div class="source-card">
                            <div class="source-header">
                                <h3>Amadeus for Developers</h3>
                                <span class="source-type">API</span>
                            </div>
                            <p>APIs de vol et services aériens</p>
                            <a href="https://developers.amadeus.com" target="_blank" class="source-link">
                                <span>developers.amadeus.com</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                        
                        <div class="source-card">
                            <div class="source-header">
                                <h3>Skyscanner Developers</h3>
                                <span class="source-type">API</span>
                            </div>
                            <p>API de recherche de vols</p>
                            <a href="https://developers.skyscanner.net" target="_blank" class="source-link">
                                <span>developers.skyscanner.net</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Plateformes de Données -->
                <div class="source-category">
                    <h2>🔧 Plateformes de Données</h2>
                    <div class="source-cards">
                        <div class="source-card">
                            <div class="source-header">
                                <h3>RapidAPI</h3>
                                <span class="source-type">Marketplace</span>
                            </div>
                            <p>Marketplace d'APIs de voyage</p>
                            <a href="https://rapidapi.com" target="_blank" class="source-link">
                                <span>rapidapi.com</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                        
                        <div class="source-card">
                            <div class="source-header">
                                <h3>Apify</h3>
                                <span class="source-type">Scraper</span>
                            </div>
                            <p>Flixbus Scraper (exemple)</p>
                            <a href="https://apify.com" target="_blank" class="source-link">
                                <span>apify.com</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Données Statistiques -->
                <div class="source-category">
                    <h2>📊 Données Statistiques</h2>
                    <div class="source-cards">
                        <div class="source-card">
                            <div class="source-header">
                                <h3>Data.gouv.fr</h3>
                                <span class="source-type">Gouvernement</span>
                            </div>
                            <p>Revenus et pauvreté des ménages - Données nationales et locales</p>
                            <a href="https://www.data.gouv.fr/datasets/revenus-et-pauvrete-des-menages-aux-niveaux-national-et-local-revenus-localises-sociaux-et-fiscaux/" target="_blank" class="source-link">
                                <span>data.gouv.fr</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                        
                        <div class="source-card">
                            <div class="source-header">
                                <h3>Stats Voyage</h3>
                                <span class="source-type">Statistiques</span>
                            </div>
                            <p>Statistiques de départ en voyage</p>
                            <a href="#" class="source-link">
                                <span>En cours de développement</span>
                                <span class="external-icon">↗</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="source-footer">
                <h3>💡 Note</h3>
                <p>Cette page répertorie les principales sources de données utilisées par DailyBase. Certaines APIs peuvent nécessiter une authentification ou des clés d'API pour être utilisées.</p>
            </div>
        </div>
    </section>
</main>

<?php include '../footer.php'; ?>