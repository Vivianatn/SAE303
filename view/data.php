<?php include '../header.php'; ?>

<main>
    <section id="data-explorer">
        <h2>Données de Fréquentation Ferroviaire</h2>
        <p>Explorez les données de fréquentation des lignes de train françaises de 2015 à 2024.</p>
        
        <!-- Contrôles de filtrage -->
        <div class="data-controls">
            <div class="control-group">
                <label for="year-select">Année :</label>
                <select id="year-select">
                    <option value="all">Toutes les années</option>
                    <option value="2023">2023</option>
                    <option value="2022">2022</option>
                    <option value="2021">2021</option>
                    <option value="2020">2020</option>
                    <option value="2019">2019</option>
                    <option value="2018">2018</option>
                    <option value="2017">2017</option>
                    <option value="2016">2016</option>
                    <option value="2015">2015</option>
                </select>
            </div>
            <div class="control-group">
                <label for="chart-type">Type de graphique :</label>
                <select id="chart-type">
                    <option value="bar">Graphique en barres</option>
                    <option value="line">Graphique linéaire</option>
                    <option value="pie">Graphique en secteurs</option>
                </select>
            </div>
            <div class="control-group">
                <label for="top-lines">Nombre de lignes :</label>
                <select id="top-lines">
                    <option value="10">Top 10</option>
                    <option value="20">Top 20</option>
                    <option value="50">Top 50</option>
                    <option value="all">Toutes</option>
                </select>
            </div>
        </div>

        <!-- Dashboard principal -->
        <div class="data-dashboard">
            <!-- Graphique principal -->
            <div class="data-card main-chart">
                <h3>Fréquentation des Lignes Ferroviaires</h3>
                <div id="main-chart" class="chart-container"></div>
            </div>
            
            <!-- Statistiques rapides -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h4>Lignes les plus fréquentées</h4>
                    <div id="top-lines-stats"></div>
                </div>
                
                <div class="stat-card">
                    <h4>Évolution 2023 vs 2015-2018</h4>
                    <div id="evolution-stats"></div>
                </div>
                
                <div class="stat-card">
                    <h4>Total des voyageurs</h4>
                    <div id="total-passengers"></div>
                </div>
                
                <div class="stat-card">
                    <h4>Impact COVID-19</h4>
                    <div id="covid-impact"></div>
                </div>
            </div>
        </div>

        <!-- Graphique d'évolution temporelle
        <div class="data-card">
            <h3>📈 Évolution Temporelle de la Fréquentation</h3>
            <div id="timeline-chart" class="chart-container"></div>
        </div> -->

        <!-- Tableau de données -->
        <div class="data-card">
            <h3>Données Détaillées</h3>
            <div class="table-controls">
                <input type="text" id="search-lines" placeholder="Rechercher une ligne...">
                <button id="export-data" class="export-btn">📥 Exporter les données</button>
            </div>
            <div class="table-container">
                <table id="data-table">
                    <thead>
                        <tr>
                            <th>Ligne</th>
                            <th>Fréquentation 2023</th>
                            <th>Moyenne 2015-2018</th>
                            <th>Évolution</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="data-table-body">
                        <!-- Données chargées dynamiquement -->
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<?php include '../footer.php'; ?>

<script src="https://d3js.org/d3.v7.min.js"></script>
<script>
// Variables globales
let gartData = [];
let filteredData = [];
let currentYear = 'all';
let currentChartType = 'bar';
let currentTopLines = 10;

// Chargement des données
async function loadData() {
    try {
        console.log('Tentative de chargement des données...');
        // Essayer plusieurs chemins possibles
        let response;
        try {
            // D'abord essayer via le script PHP
            response = await fetch('../test-json.php');
            if (response.ok) {
                const testData = await response.json();
                if (testData.success) {
                    console.log('Test JSON réussi, chargement des vraies données...');
                    response = await fetch('../data/gart_france.json');
                } else {
                    throw new Error(testData.error);
                }
            } else {
                throw new Error('Test JSON échoué');
            }
        } catch (e) {
            console.log('Script PHP échoué, essai direct...');
            try {
                response = await fetch('../data/gart_france.json');
            } catch (e2) {
                console.log('Chemin relatif échoué, essai avec chemin absolu...');
                response = await fetch('/data/gart_france.json');
            }
        }
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        console.log('Réponse reçue, parsing JSON...');
        gartData = await response.json();
        console.log('Données chargées:', gartData.length, 'éléments');
        
        // Vérifier que les données ne sont pas vides
        if (!gartData || gartData.length === 0) {
            throw new Error('Le fichier JSON est vide ou invalide');
        }
        
        // Nettoyer et formater les données
        gartData = gartData.map(item => ({
            ...item,
            'Fréquentation 2023': parseInt((item['Fréquentation 2023'] || '0').toString().replace(/\s/g, '')),
            'Moyenne 2015-2018': parseFloat((item['Moyenne 2015-2018'] || '0').toString().replace(/\s/g, '').replace(',', '.')),
            'Évolution': parseFloat((item['Évolution'] || '0').toString().replace('%', '').replace(' ', '')),
            // Parser les données de fréquentation historique
            'FréquentationHistorique': parseFrequentationData(item['Fréquentation'] || '{}')
        }));
        
        console.log('Données formatées:', gartData.length, 'éléments');
        
        // Trier les données par fréquentation 2023 (décroissant)
        gartData.sort((a, b) => b['Fréquentation 2023'] - a['Fréquentation 2023']);
        
        filteredData = [...gartData];
        initializeDashboard();
    } catch (error) {
        console.error('Erreur lors du chargement des données:', error);
        console.log('Utilisation des données d\'exemple...');
        
        // Données d'exemple en cas d'échec
        gartData = [
            {
                'CODE_LIGNE': 272000,
                'LIB_LIGNE': 'Ligne de Paris-Nord à Lille',
                'Fréquentation 2023': 389452423,
                'Moyenne 2015-2018': 357827598.5,
                'Évolution': 9,
                'FréquentationHistorique': {
                    '2015': 350564824,
                    '2016': 356115178,
                    '2017': 364789057,
                    '2018': 359841335,
                    '2019': 360723195,
                    '2020': 146081311,
                    '2021': 211538560,
                    '2022': 313450340,
                    '2023': 335281389
                }
            },
            {
                'CODE_LIGNE': 830000,
                'LIB_LIGNE': 'Ligne de Paris-Lyon à Marseille-St-Charles',
                'Fréquentation 2023': 293724945,
                'Moyenne 2015-2018': 269540592.25,
                'Évolution': 9,
                'FréquentationHistorique': {
                    '2015': 267943992,
                    '2016': 268281703,
                    '2017': 274425057,
                    '2018': 267511617,
                    '2019': 274115074,
                    '2020': 138262251,
                    '2021': 215525694,
                    '2022': 251025768,
                    '2023': 270664183
                }
            },
            {
                'CODE_LIGNE': 570000,
                'LIB_LIGNE': 'Ligne de Paris-Austerlitz à Bordeaux-St-Jean',
                'Fréquentation 2023': 150768894,
                'Moyenne 2015-2018': 150894123.5,
                'Évolution': 0,
                'FréquentationHistorique': {
                    '2015': 148112762,
                    '2016': 150656961,
                    '2017': 153213720,
                    '2018': 151593051,
                    '2019': 148411408,
                    '2020': 72848221,
                    '2021': 110679451,
                    '2022': 124445192,
                    '2023': 133229636
                }
            }
        ];
        
        filteredData = [...gartData];
        initializeDashboard();
        showError(`Données d'exemple chargées (${error.message})`);
    }
}

// Parser les données de fréquentation historique
function parseFrequentationData(freqString) {
    try {
        // Vérifier que la chaîne existe et n'est pas vide
        if (!freqString || typeof freqString !== 'string') {
            return {};
        }
        
        // Enlever les accolades et parser le JSON
        const cleanString = freqString.replace(/{|}/g, '');
        const pairs = cleanString.split(', ');
        const result = {};
        
        pairs.forEach(pair => {
            const [year, value] = pair.split(': ');
            if (year && value) {
                result[year] = parseInt(value);
            }
        });
        
        return result;
    } catch (error) {
        console.error('Erreur parsing fréquentation:', error);
        return {};
    }
}

// Initialiser le dashboard
function initializeDashboard() {
    updateMainChart();
    updateStats();
    updateTable();
    setupEventListeners();
}

// Mettre à jour le graphique principal
function updateMainChart() {
    const container = d3.select('#main-chart');
    container.selectAll('*').remove();
    
    const data = getFilteredData();
    const width = 800;
    const height = 400;
    const margin = { top: 20, right: 30, bottom: 100, left: 60 };
    
    const svg = container.append('svg')
        .attr('viewBox', `0 0 ${width} ${height}`)
        .attr('width', '100%')
        .attr('height', '100%');
    
    if (currentChartType === 'bar') {
        createBarChart(svg, data, width, height, margin);
    } else if (currentChartType === 'line') {
        createLineChart(svg, data, width, height, margin);
    } else if (currentChartType === 'pie') {
        createPieChart(svg, data, width, height);
    }
}

// Créer un graphique en barres
function createBarChart(svg, data, width, height, margin) {
    const x = d3.scaleBand()
        .domain(data.map(d => d['LIB_LIGNE'].substring(0, 30) + '...'))
        .range([margin.left, width - margin.right])
        .padding(0.1);
    
    const y = d3.scaleLinear()
        .domain([0, d3.max(data, d => d['Fréquentation 2023'])])
        .range([height - margin.bottom, margin.top]);
    
    // Barres
    svg.selectAll('rect')
        .data(data)
        .join('rect')
        .attr('x', d => x(d['LIB_LIGNE'].substring(0, 30) + '...'))
        .attr('y', d => y(d['Fréquentation 2023']))
        .attr('width', x.bandwidth())
        .attr('height', d => height - margin.bottom - y(d['Fréquentation 2023']))
        .attr('fill', d => d['Évolution'] > 0 ? '#7B2BE0' : '#E625C4')
        .attr('opacity', 0.8)
        .on('mouseover', function(event, d) {
            showTooltip(event, d);
        })
        .on('mouseout', hideTooltip);
    
    // Axes
    svg.append('g')
        .attr('transform', `translate(0,${height - margin.bottom})`)
        .call(d3.axisBottom(x))
        .selectAll('text')
        .attr('transform', 'rotate(-45)')
        .style('text-anchor', 'end');
    
    svg.append('g')
        .attr('transform', `translate(${margin.left},0)`)
        .call(d3.axisLeft(y).tickFormat(d3.format('.2s')));
}

// Créer un graphique linéaire
function createLineChart(svg, data, width, height, margin) {
    // Pour le graphique linéaire, on utilise les données historiques
    const allYears = ['2015', '2016', '2017', '2018', '2019', '2020', '2021', '2022', '2023'];
    const topLines = data.slice(0, 5); // Top 5 lignes
    
    const x = d3.scaleBand()
        .domain(allYears)
        .range([margin.left, width - margin.right]);
    
    const y = d3.scaleLinear()
        .domain([0, d3.max(topLines, d => d3.max(allYears, year => d['FréquentationHistorique'][year] || 0))])
        .range([height - margin.bottom, margin.top]);
    
    const line = d3.line()
        .x(d => x(d.year) + x.bandwidth() / 2)
        .y(d => y(d.value))
        .curve(d3.curveMonotoneX);
    
    const colors = d3.scaleOrdinal()
        .domain(topLines.map(d => d['LIB_LIGNE']))
        .range(['#7B2BE0', '#E625C4', '#B62BE0', '#E3748D', '#CB74E5']);
    
    topLines.forEach((lineData, i) => {
        const linePoints = allYears.map(year => ({
            year,
            value: lineData['FréquentationHistorique'][year] || 0
        }));
        
        svg.append('path')
            .datum(linePoints)
            .attr('fill', 'none')
            .attr('stroke', colors(lineData['LIB_LIGNE']))
            .attr('stroke-width', 3)
            .attr('d', line);
    });
    
    // Axes
    svg.append('g')
        .attr('transform', `translate(0,${height - margin.bottom})`)
        .call(d3.axisBottom(x));
    
    svg.append('g')
        .attr('transform', `translate(${margin.left},0)`)
        .call(d3.axisLeft(y).tickFormat(d3.format('.2s')));
}

// Créer un graphique en secteurs
function createPieChart(svg, data, width, height) {
    const radius = Math.min(width, height) / 2 - 40;
    const g = svg.append('g')
        .attr('transform', `translate(${width/2},${height/2})`);
    
    const pie = d3.pie()
        .value(d => d['Fréquentation 2023'])
        .sort(null);
    
    const arc = d3.arc()
        .innerRadius(0)
        .outerRadius(radius);
    
    const colors = d3.scaleOrdinal()
        .range(['#7B2BE0', '#E625C4', '#B62BE0', '#E3748D', '#CB74E5', '#8478E3']);
    
    const arcs = g.selectAll('arc')
        .data(pie(data))
        .enter()
        .append('g')
        .attr('class', 'arc');
    
    arcs.append('path')
        .attr('d', arc)
        .attr('fill', (d, i) => colors(i))
        .on('mouseover', function(event, d) {
            showTooltip(event, d.data);
        })
        .on('mouseout', hideTooltip);
    
    // Labels
    arcs.append('text')
        .attr('transform', d => `translate(${arc.centroid(d)})`)
        .attr('text-anchor', 'middle')
        .text(d => d.data['LIB_LIGNE'].substring(0, 15) + '...')
        .style('font-size', '10px')
        .style('fill', 'white');
}

// Obtenir les données filtrées
function getFilteredData() {
    let data = [...gartData];
    
    if (currentTopLines !== 'all') {
        data = data.slice(0, parseInt(currentTopLines));
    }
    
    return data;
}

// Mettre à jour les statistiques
function updateStats() {
    updateTopLinesStats();
    updateEvolutionStats();
    updateTotalPassengers();
    updateCovidImpact();
}

function updateTopLinesStats() {
    const topLines = gartData.slice(0, 5);
    const container = d3.select('#top-lines-stats');
    container.selectAll('*').remove();
    
    topLines.forEach((line, i) => {
        container.append('div')
            .attr('class', 'stat-item')
            .html(`
                <span class="rank">${i + 1}.</span>
                <span class="line-name">${line['LIB_LIGNE'].substring(0, 25)}...</span>
                <span class="value">${formatNumber(line['Fréquentation 2023'])}</span>
            `);
    });
}

function updateEvolutionStats() {
    const container = d3.select('#evolution-stats');
    container.selectAll('*').remove();
    
    const positive = gartData.filter(d => d['Évolution'] > 0).length;
    const negative = gartData.filter(d => d['Évolution'] < 0).length;
    const stable = gartData.filter(d => d['Évolution'] === 0).length;
    
    container.html(`
        <div class="stat-item">
            <span class="label">📈 En hausse</span>
            <span class="value positive">${positive}</span>
        </div>
        <div class="stat-item">
            <span class="label">📉 En baisse</span>
            <span class="value negative">${negative}</span>
        </div>
        <div class="stat-item">
            <span class="label">➡️ Stable</span>
            <span class="value stable">${stable}</span>
        </div>
    `);
}

function updateTotalPassengers() {
    const total = gartData.reduce((sum, d) => sum + d['Fréquentation 2023'], 0);
    const container = d3.select('#total-passengers');
    container.html(`
        <div class="big-number">${formatNumber(total)}</div>
        <div class="label">Voyageurs en 2023</div>
    `);
}

function updateCovidImpact() {
    const preCovid = gartData.reduce((sum, d) => sum + d['Moyenne 2015-2018'], 0);
    const covid2020 = gartData.reduce((sum, d) => sum + (d['FréquentationHistorique']['2020'] || 0), 0);
    const impact = ((covid2020 - preCovid) / preCovid * 100).toFixed(1);
    
    const container = d3.select('#covid-impact');
    container.html(`
        <div class="big-number ${impact < 0 ? 'negative' : 'positive'}">${impact}%</div>
        <div class="label">Impact COVID-19 en 2020</div>
    `);
}

// Mettre à jour le tableau
function updateTable() {
    const tbody = d3.select('#data-table-body');
    tbody.selectAll('*').remove();
    
    const data = getFilteredData();
    
    const rows = tbody.selectAll('tr')
        .data(data)
        .enter()
        .append('tr');
    
    rows.append('td')
        .text(d => d['LIB_LIGNE']);
    
    rows.append('td')
        .text(d => formatNumber(d['Fréquentation 2023']));
    
    rows.append('td')
        .text(d => formatNumber(d['Moyenne 2015-2018']));
    
    rows.append('td')
        .html(d => `<span class="evolution ${d['Évolution'] > 0 ? 'positive' : d['Évolution'] < 0 ? 'negative' : 'stable'}">${d['Évolution']}%</span>`);
    
    rows.append('td')
        .html('<button class="btn-small" onclick="showLineDetails(this)">Détails</button>');
}

// Configuration des événements
function setupEventListeners() {
    d3.select('#year-select').on('change', function() {
        currentYear = this.value;
        updateMainChart();
        updateTable();
    });
    
    d3.select('#chart-type').on('change', function() {
        currentChartType = this.value;
        updateMainChart();
    });
    
    d3.select('#top-lines').on('change', function() {
        currentTopLines = this.value;
        updateMainChart();
        updateTable();
    });
    
    d3.select('#search-lines').on('input', function() {
        const searchTerm = this.value.toLowerCase();
        filteredData = gartData.filter(d => 
            d['LIB_LIGNE'].toLowerCase().includes(searchTerm)
        );
        updateTable();
    });
    
    d3.select('#export-data').on('click', exportData);
}

// Fonctions utilitaires
function formatNumber(num) {
    return new Intl.NumberFormat('fr-FR').format(num);
}

function showTooltip(event, d) {
    const tooltip = d3.select('body').append('div')
        .attr('class', 'chart-tooltip')
        .style('position', 'absolute')
        .style('background', 'rgba(0,0,0,0.8)')
        .style('color', 'white')
        .style('padding', '10px')
        .style('border-radius', '5px')
        .style('pointer-events', 'none')
        .style('z-index', '1000')
        .style('opacity', 0);
    
    tooltip.transition().duration(200).style('opacity', 1);
    tooltip.html(`
        <strong>${d['LIB_LIGNE']}</strong><br>
        Fréquentation 2023: ${formatNumber(d['Fréquentation 2023'])}<br>
        Évolution: ${d['Évolution']}%
    `)
    .style('left', (event.pageX + 10) + 'px')
    .style('top', (event.pageY - 10) + 'px');
}

function hideTooltip() {
    d3.selectAll('.chart-tooltip').remove();
}

function showLineDetails(button) {
    const row = button.closest('tr');
    const lineName = row.cells[0].textContent;
    const lineData = gartData.find(d => d['LIB_LIGNE'] === lineName);
    
    if (lineData) {
        alert(`Détails de ${lineName}:\n\nFréquentation 2023: ${formatNumber(lineData['Fréquentation 2023'])}\nMoyenne 2015-2018: ${formatNumber(lineData['Moyenne 2015-2018'])}\nÉvolution: ${lineData['Évolution']}%`);
    }
}

function exportData() {
    const csv = d3.csvFormat(gartData.map(d => ({
        'Ligne': d['LIB_LIGNE'],
        'Fréquentation 2023': d['Fréquentation 2023'],
        'Moyenne 2015-2018': d['Moyenne 2015-2018'],
        'Évolution (%)': d['Évolution']
    })));
    
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'frequentation_ferroviaire_2023.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}

function showError(message) {
    const container = d3.select('#main-chart');
    container.html(`<div class="error-message">${message}</div>`);
}

// Initialisation
document.addEventListener('DOMContentLoaded', loadData);
</script>