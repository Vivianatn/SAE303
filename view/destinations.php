<?php
include '../header.php';
?>

<main>
    <!-- Section Carte et Graphique -->
    <section id="carte-france">
        <h2>Carte de France interactive</h2>
        <p>Cliquez sur un département pour zoomer et voir plus d'informations. Cliquez à nouveau pour dézoomer.</p>
        
        <div class="map-chart-container">
            <div class="map-container">
                <div id="map" style="width:100%; height:500px;"></div>
                <button id="reset-zoom" class="reset-zoom-btn" style="display:none;">🔍 Dézoomer</button>
            </div>
            
            <div class="chart-container" id="chart-container">
                <h3 id="chart-title" style="display:none;">Répartition des richesses</h3>
                <div id="chart" style="width:100%; height:500px;"></div>
            </div>
        </div>
    </section>

    <!-- Section Destinations -->
    <section id="destinations">
        <h2>Destinations en Train</h2>
        <p>Découvrez les plus belles destinations accessibles en train à travers la France.</p>
        
        <div class="destinations-grid">
            <div class="destination-card">
                <h3>Paris</h3>
                <p>La capitale accessible depuis toute la France</p>
                <span class="price">À partir de 15€</span>
            </div>
            <div class="destination-card">
                <h3>Lyon</h3>
                <p>Gastronomie et patrimoine historique</p>
                <span class="price">À partir de 25€</span>
            </div>
            <div class="destination-card">
                <h3>Marseille</h3>
                <p>Méditerranée et culture provençale</p>
                <span class="price">À partir de 35€</span>
            </div>
            <div class="destination-card">
                <h3>Bordeaux</h3>
                <p>Vignobles et architecture classique</p>
                <span class="price">À partir de 30€</span>
            </div>
        </div>
    </section>
</main>

<?php include '../footer.php'; ?>

<script src="https://d3js.org/d3.v7.min.js"></script>

<script>
function initMap() {
    if (typeof d3 === 'undefined') {
        setTimeout(initMap, 100);
        return;
    }

    const width = 700; 
    const height = 450; 

    const projection = d3.geoConicConformal()
        .center([2.454071, 46.279229])
        .translate([width / 2, height / 2])
        .scale(2700);

    const path = d3.geoPath().projection(projection);

    const svg = d3.select("#map")
        .append("svg")
        .attr("viewBox", `0 0 ${width} ${height}`)
        .attr("width", "100%")
        .attr("height", "100%")
        .style("display", "block")
        .style("margin", "0 auto")
        .style("background", "transparent");

    const g = svg.append("g");
    
    // Variables pour le zoom
    let isZoomed = false;
    let currentTransform = null;
    let currentScale = 1;
    let currentTranslate = [0, 0];
    
    // Support du zoom avec la molette de la souris
    const zoom = d3.zoom()
        .scaleExtent([0.5, 8])
        .on("zoom", function(event) {
            const { transform } = event;
            currentScale = transform.k;
            currentTranslate = [transform.x, transform.y];
            g.attr("transform", transform);
        });
    
    svg.call(zoom);
    
    // Fonction de dézoom définie en premier
    function resetZoom() {
        isZoomed = false;
        currentTransform = null;
        currentScale = 1;
        currentTranslate = [0, 0];
        
        g.transition().duration(750)
            .attr("transform", "translate(0,0) scale(1)");
        
        // Masquer le bouton de dézoom
        const resetBtn = document.getElementById('reset-zoom');
        if (resetBtn) {
            resetBtn.style.display = 'none';
        }
        
        // Masquer le panneau de droite
        const chartContainer = document.getElementById('chart-container');
        const mapChartContainer = document.querySelector('.map-chart-container');
        if (chartContainer && mapChartContainer) {
            mapChartContainer.classList.remove('chart-visible');
        }
        
        // Masquer le graphique
        document.getElementById('chart-title').style.display = 'none';
        d3.select("#chart").selectAll("*").remove();
        
        // Masquer le panneau d'info
        const infoPanel = document.getElementById('destination-info');
        if (infoPanel) {
            infoPanel.remove();
        }
    }

    const regionsParDepartement = {
        "01": "Auvergne-Rhône-Alpes", "02": "Hauts-de-France", "03": "Auvergne-Rhône-Alpes",
        "04": "Provence-Alpes-Côte d'Azur", "05": "Provence-Alpes-Côte d'Azur",
        "06": "Provence-Alpes-Côte d'Azur", "07": "Auvergne-Rhône-Alpes", "08": "Grand Est",
        "09": "Occitanie", "10": "Grand Est", "11": "Occitanie", "12": "Occitanie",
        "13": "Provence-Alpes-Côte d'Azur", "14": "Normandie", "15": "Auvergne-Rhône-Alpes",
        "16": "Nouvelle-Aquitaine", "17": "Nouvelle-Aquitaine", "18": "Centre-Val de Loire",
        "19": "Nouvelle-Aquitaine", "2A": "Corse", "2B": "Corse", "21": "Bourgogne-Franche-Comté",
        "22": "Bretagne", "23": "Nouvelle-Aquitaine", "24": "Nouvelle-Aquitaine",
        "25": "Bourgogne-Franche-Comté", "26": "Auvergne-Rhône-Alpes",
        "27": "Normandie", "28": "Centre-Val de Loire", "29": "Bretagne",
        "30": "Occitanie", "31": "Occitanie", "32": "Occitanie",
        "33": "Nouvelle-Aquitaine", "34": "Occitanie", "35": "Bretagne",
        "36": "Centre-Val de Loire", "37": "Centre-Val de Loire", "38": "Auvergne-Rhône-Alpes",
        "39": "Bourgogne-Franche-Comté", "40": "Nouvelle-Aquitaine", "41": "Centre-Val de Loire",
        "42": "Auvergne-Rhône-Alpes", "43": "Auvergne-Rhône-Alpes", "44": "Pays de la Loire",
        "45": "Centre-Val de Loire", "46": "Occitanie", "47": "Nouvelle-Aquitaine",
        "48": "Occitanie", "49": "Pays de la Loire", "50": "Normandie",
        "51": "Grand Est", "52": "Grand Est", "53": "Pays de la Loire",
        "54": "Grand Est", "55": "Grand Est", "56": "Bretagne", "57": "Grand Est",
        "58": "Bourgogne-Franche-Comté", "59": "Hauts-de-France", "60": "Hauts-de-France",
        "61": "Normandie", "62": "Hauts-de-France", "63": "Auvergne-Rhône-Alpes",
        "64": "Nouvelle-Aquitaine", "65": "Occitanie", "66": "Occitanie",
        "67": "Grand Est", "68": "Grand Est", "69": "Auvergne-Rhône-Alpes",
        "70": "Bourgogne-Franche-Comté", "71": "Bourgogne-Franche-Comté",
        "72": "Pays de la Loire", "73": "Auvergne-Rhône-Alpes",
        "74": "Auvergne-Rhône-Alpes", "75": "Île-de-France", "76": "Normandie",
        "77": "Île-de-France", "78": "Île-de-France", "79": "Nouvelle-Aquitaine",
        "80": "Hauts-de-France", "81": "Occitanie", "82": "Occitanie",
        "83": "Provence-Alpes-Côte d'Azur", "84": "Provence-Alpes-Côte d'Azur",
        "85": "Pays de la Loire", "86": "Nouvelle-Aquitaine", "87": "Nouvelle-Aquitaine",
        "88": "Grand Est", "89": "Bourgogne-Franche-Comté", "90": "Bourgogne-Franche-Comté",
        "91": "Île-de-France", "92": "Île-de-France", "93": "Île-de-France",
        "94": "Île-de-France", "95": "Île-de-France"
    };

    d3.json("../data/departments.json").then(france => {
        g.selectAll("path")
            .data(france.features)
            .join("path")
            .attr("d", path)
            .attr("fill", "#7B2BE0")
            .attr("stroke", "white")
            .attr("stroke-width", 0.5)
            .style("cursor", "pointer")
            .style("opacity", 0.9)
            .on("mouseover", function(event, d) {
                const region = regionsParDepartement[d.properties.code] || "Inconnue";
                d3.select(this).attr("fill", "#E625C4").style("opacity", 1);
                showTooltip(event, d.properties.nom, region);
            })
            .on("mousemove", moveTooltip)
            .on("mouseout", function() {
                d3.select(this).attr("fill", "#7B2BE0").style("opacity", 0.9);
                hideTooltip();
            })
            .on("click", clicked);

        function clicked(event, d) {
            // Si on est déjà zoomé, dézoomer
            if (isZoomed) {
                resetZoom();
                return;
            }
            
            // Zoomer sur le département
            const [[x0, y0], [x1, y1]] = path.bounds(d);
            const dx = x1 - x0;
            const dy = y1 - y0;
            const x = (x0 + x1) / 2;
            const y = (y0 + y1) / 2;
            const scale = Math.max(1, Math.min(8, 0.9 / Math.max(dx / width, dy / height))); 
            const translate = [width / 2 - scale * x, height / 2 - scale * y];
            
            currentTransform = { translate, scale };
            currentScale = scale;
            currentTranslate = translate;
            isZoomed = true;
            
            g.transition().duration(750)
                .attr("transform", `translate(${translate}) scale(${scale})`);

            const region = regionsParDepartement[d.properties.code] || "Inconnue";
            showDestinationInfo({...d.properties, region});
            
            // Afficher le panneau de droite
            const chartContainer = document.getElementById('chart-container');
            const mapChartContainer = document.querySelector('.map-chart-container');
            if (chartContainer && mapChartContainer) {
                mapChartContainer.classList.add('chart-visible');
            }
            
            // Afficher le bouton de dézoom
            const resetBtn = document.getElementById('reset-zoom');
            if (resetBtn) {
                resetBtn.style.display = 'block';
            }
        }
        
        // Rendre la fonction accessible globalement
        window.resetZoom = resetZoom;
    });

    const tooltip = d3.select("body").append("div")
        .attr("class", "map-tooltip")
        .style("position", "absolute")
        .style("background", "rgba(0,0,0,0.8)")
        .style("color", "white")
        .style("padding", "10px")
        .style("pointer-events", "none")
        .style("z-index", "1000")
        .style("opacity", 0);

    function showTooltip(event, dept, region) {
        tooltip.transition().duration(200).style("opacity", 1);
        tooltip.html(`<strong>${dept}</strong><br><small>Région : ${region}</small>`)
               .style("left", (event.pageX + 10) + "px")
               .style("top", (event.pageY - 10) + "px");
    }

    function moveTooltip(event) {
        tooltip.style("left", (event.pageX + 10) + "px")
               .style("top", (event.pageY - 10) + "px");
    }

    function hideTooltip() {
        tooltip.transition().duration(200).style("opacity", 0);
    }

    // ⚡ Modification : récupérer les données depuis JSON externe
    function showDestinationInfo(props) {
        let infoPanel = document.getElementById('destination-info');
        if (!infoPanel) {
            infoPanel = document.createElement('div');
            infoPanel.id = 'destination-info';
            infoPanel.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #7B2BE0 0%, #B62BE0 100%);
                color: white;
                padding: 16px;
                box-shadow: 0 4px 20px rgba(123, 43, 224, 0.3);
                z-index: 1000;
                max-width: 320px;
                animation: slideIn 0.3s ease;
            `;
            document.body.appendChild(infoPanel);
        }

        infoPanel.innerHTML = `
            <h3 style="margin:0 0 6px 0;">${props.nom}</h3>
            <p style="margin:0 0 10px 0;">Région : <strong>${props.region}</strong></p>
            <button id="close-destination-info" style="
                color: white;
                padding: 6px 10px;
                cursor: pointer;
                margin-top: 10px;
                width: 100%;
                background: rgba(255,255,255,0.08);
                border: none;
                border-radius: 4px;
            ">Fermer</button>
        `;

        document.getElementById('close-destination-info').onclick = () => infoPanel.remove();

        // Récupérer les données de richesse et les filtrer par département
        d3.json("../data/wealth_france.json").then(allData => {
            // Filtrer les données par code département (2 premiers chiffres du CODGEO)
            const deptCode = props.code.padStart(2, '0');
            const data = allData.filter(d => {
                const codeGeo = d.CODGEO.toString();
                return codeGeo.startsWith(deptCode) && d.MED21 !== "s" && d.MED21 !== null;
            });

            // Créer des tranches de revenus pour le graphique
            const processedData = createWealthCategories(data);
            
            document.getElementById('chart-title').textContent = `Répartition des richesses — ${props.nom} (${props.region})`;
            document.getElementById('chart-title').style.display = 'block';
            drawGroupedBarChart(processedData);
        });
    }

    // Fonction pour créer des catégories de richesse basées sur les revenus médians
    function createWealthCategories(data) {
        const medians = data.map(d => parseInt(d.MED21)).filter(val => !isNaN(val));
        
        if (medians.length === 0) {
            return [
                { wealth: "Aucune donnée", value: 1 }
            ];
        }

        // Créer des tranches de revenus
        const min = Math.min(...medians);
        const max = Math.max(...medians);
        const step = (max - min) / 5;

        const categories = [
            { wealth: "Très faible", min: 0, max: min + step, count: 0 },
            { wealth: "Faible", min: min + step, max: min + step * 2, count: 0 },
            { wealth: "Moyen", min: min + step * 2, max: min + step * 3, count: 0 },
            { wealth: "Élevé", min: min + step * 3, max: min + step * 4, count: 0 },
            { wealth: "Très élevé", min: min + step * 4, max: Infinity, count: 0 }
        ];

        medians.forEach(median => {
            const category = categories.find(cat => median >= cat.min && median < cat.max);
            if (category) {
                category.count++;
            }
        });

        return categories.map(cat => ({
            wealth: cat.wealth,
            value: cat.count
        }));
    }

    function drawGroupedBarChart(data) {
        const container = d3.select("#chart");
        container.selectAll("*").remove();

        const width = 900, height = 340, margin = { top: 20, right: 20, bottom: 50, left: 60 };
        const x = d3.scaleBand().domain(data.map(d => d.wealth)).range([margin.left, width - margin.right]).padding(0.2);
        const y = d3.scaleLinear().domain([0, d3.max(data, d => d.value) || 1]).range([height - margin.bottom, margin.top]);

        const svg = container.append("svg").attr("viewBox", `0 0 ${width} ${height}`).attr("width", "100%");

        // Titre du graphique supprimé pour un affichage plus propre

        // Créer les barres
        svg.selectAll("rect")
            .data(data)
            .join("rect")
            .attr("x", d => x(d.wealth))
            .attr("y", d => y(d.value))
            .attr("height", d => y(0) - y(d.value))
            .attr("width", x.bandwidth())
            .attr("fill", "#7B2BE0")
            .attr("stroke", "#5A1FA8")
            .attr("stroke-width", 1)
            .on("mouseover", function(event, d) {
                d3.select(this).attr("fill", "#E625C4");
                // Afficher un tooltip
                const tooltip = d3.select("body").append("div")
                    .attr("class", "chart-tooltip")
                    .style("position", "absolute")
                    .style("background", "rgba(0,0,0,0.8)")
                    .style("color", "white")
                    .style("padding", "8px")
                    .style("border-radius", "4px")
                    .style("pointer-events", "none")
                    .style("z-index", "1000")
                    .style("opacity", 0);
                
                tooltip.transition().duration(200).style("opacity", 1);
                tooltip.html(`${d.wealth}: ${d.value} communes`)
                    .style("left", (event.pageX + 10) + "px")
                    .style("top", (event.pageY - 10) + "px");
            })
            .on("mouseout", function() {
                d3.select(this).attr("fill", "#7B2BE0");
                d3.selectAll(".chart-tooltip").remove();
            });

        // Ajouter les axes
        svg.append("g")
            .attr("transform", `translate(0,${height - margin.bottom})`)
            .call(d3.axisBottom(x))
            .selectAll("text")
            .style("text-anchor", "middle")
            .style("font-size", "12px");

        svg.append("g")
            .attr("transform", `translate(${margin.left},0)`)
            .call(d3.axisLeft(y))
            .selectAll("text")
            .style("font-size", "12px");

        // Labels d'axes supprimés pour un affichage plus épuré
    }
}

document.addEventListener('DOMContentLoaded', function() {
    initMap();
    
    // Événement pour le bouton de dézoom (avec délai pour s'assurer que le bouton existe)
    setTimeout(() => {
        const resetBtn = document.getElementById('reset-zoom');
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                if (window.resetZoom) {
                    window.resetZoom();
                }
            });
        }
    }, 100);
});
</script>
