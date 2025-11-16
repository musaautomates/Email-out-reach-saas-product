<?php
/*
Template Name: Email Outreach system
Template Post Type: page
*/
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Outreach Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <style>
        :root {
            --bg-color: #f8f9fa;
            --sidebar-bg: #ffffff;
            --card-bg: #ffffff;
            --font-color: #212529;
            --font-color-secondary: #6c757d;
            --border-color: #e9ecef;
            --primary-purple: #6e41e2;
            --primary-blue: #4a90e2;
            --green-color: #28a745;
            --red-color: #dc3545;
            --passive-color: #ced4da;
        }

        html, body {
            height: 100vh;
            width: 100vw;
            margin: 0;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--bg-color);
            color: var(--font-color);
        }

        body {
            display: flex;
        }

        .sidebar {
            width: 80px;
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 20px;
            flex-shrink: 0;
        }

        .sidebar .logo {
            width: 40px;
            height: 40px;
            background-color: var(--primary-purple);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .sidebar .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 25px;
            cursor: pointer;
            color: var(--font-color-secondary);
        }
        
        .sidebar .nav-item.active {
            color: var(--primary-purple);
        }

        .sidebar .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            width: 4px;
            height: 40px;
            background-color: var(--primary-purple);
            border-top-right-radius: 4px;
            border-bottom-right-radius: 4px;
        }

        .sidebar .nav-item svg {
            width: 24px;
            height: 24px;
            margin-bottom: 5px;
        }

        .sidebar .nav-item span {
            font-size: 12px;
        }

        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }

        .main-content-header {
            padding: 20px 30px 0 30px;
            flex-shrink: 0;
        }
        
        .dashboard-scroll-area {
            flex-grow: 1;
            overflow-y: auto;
            padding: 20px 30px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        header h1 {
            font-size: 28px;
            font-weight: 600;
            margin: 0;
        }

        header .edit-button {
            background-color: var(--primary-purple);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        header .edit-button:hover {
            background-color: #5834b3;
        }

        .tabs {
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .tabs button {
            background: none;
            border: none;
            padding: 15px 20px;
            font-size: 16px;
            cursor: pointer;
            color: var(--font-color-secondary);
            border-bottom: 3px solid transparent;
            margin-bottom: -1px;
        }

        .tabs button.active {
            color: var(--primary-blue);
            border-bottom: 3px solid var(--primary-blue);
        }

        .filters {
            display: flex;
            gap: 20px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-size: 12px;
            color: var(--font-color-secondary);
            margin-bottom: 5px;
        }

        .filter-group select {
            padding: 8px 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: white;
            min-width: 150px;
        }

        .dashboard-grid {
            display: grid;
            gap: 20px;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
        }

        .metric-card .title {
            font-size: 14px;
            color: var(--font-color-secondary);
            margin-bottom: 10px;
        }

        .metric-card .value {
            font-size: 32px;
            font-weight: 600;
        }

        .metric-card .trend {
            font-size: 14px;
            margin-left: 10px;
        }

        .metric-card .trend.positive { color: var(--green-color); }
        .metric-card .trend.negative { color: var(--red-color); }

        .chart-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .chart-card h3 {
            font-size: 18px;
            font-weight: 600;
            margin-top: 0;
            flex-shrink: 0;
        }
        
        .history-card {
            grid-column: 1 / -1;
        }
        
        .chart-container {
            position: relative;
            width: 100%;
            flex-grow: 1;
        }
        
        #goalGauge-container { height: 180px; }
        #funnelChart-container { height: 180px; }
        #historyChart-container { height: 350px; }

        .chart-container canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        
        .legend {
            list-style: none;
            padding: 0;
            margin-top: 20px;
            flex-shrink: 0;
        }

        .legend li {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            justify-content: space-between;
        }
        
        .legend .label { display: flex; align-items: center; }

        .legend .color-box {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 10px;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo">U</div>
        <div class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <span>Dashboards</span>
        </div>
        <div class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <span>People</span>
        </div>
        <div class="nav-item active">
             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
            <span>Feedback</span>
        </div>
        <div class="nav-item">
             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            <span>Analytics</span>
        </div>
    </aside>

    <main class="main-content">
        <div class="main-content-header">
            <header>
                <h1>Email Outreach</h1>
                <button class="edit-button">Edit Campaign</button>
            </header>
            <div class="tabs">
                <button class="active">Overview</button>
                <button>Templates</button>
                <button>Sequences</button>
            </div>
            <div class="filters">
                 <div class="filter-group">
                    <label for="campaign">Campaign</label>
                    <select id="campaign">
                        <option>All campaigns</option>
                        <option>Q3 Product Launch</option>
                        <option>New Lead Nurturing</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="team">Team</label>
                    <select id="team">
                        <option>All teams</option>
                        <option>Sales Team A</option>
                        <option>Marketing</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="time">Time Period</label>
                    <select id="time">
                        <option>Last 7 days</option>
                        <option>Last 30 days</option>
                        <option>Last 90 days</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="dashboard-scroll-area">
            <div class="dashboard-grid">
                <div class="metrics-grid">
                    <div class="card metric-card">
                        <div class="title">Emails Sent</div>
                        <div class="value">10 <span class="trend positive">&#x2191; 10%</span></div>
                    </div>
                    <div class="card metric-card">
                        <div class="title">Replies Received</div>
                        <div class="value">8 <span class="trend positive">&#x2191; 50%</span></div>
                    </div>
                    <div class="card metric-card">
                        <div class="title">Reply Rate</div>
                        <div class="value">43.8% <span class="trend positive">&#x2191; 45%</span></div>
                    </div>
                    <div class="card metric-card">
                        <div class="title">Meetings Booked</div>
                        <div class="value">8 <span class="trend positive">&#x2191; 60%</span></div>
                    </div>
                </div>

                <div class="chart-grid">
                    <div class="card chart-card">
                        <h3>Meetings Booked Goal</h3>
                        <div id="goalGauge-container" class="chart-container">
                            <canvas id="goalGauge"></canvas>
                        </div>
                    </div>
                    <div class="card chart-card">
                        <h3>Response Breakdown</h3>
                        <div id="funnelChart-container" class="chart-container">
                            <canvas id="funnelChart"></canvas>
                        </div>
                        <ul class="legend">
                             <li>
                                <div class="label"><span class="color-box" style="background-color: var(--green-color);"></span>Meetings Booked</div>
                                <span>3,000 (86%)</span>
                            </li>
                             <li>
                                <div class="label"><span class="color-box" style="background-color: var(--passive-color);"></span>Other Replies</div>
                                <span>500 (14%)</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card history-card">
                    <h3>Campaign History</h3>
                    <div id="historyChart-container" class="chart-container">
                        <canvas id="historyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Chart.defaults.maintainAspectRatio = false;

            const getCssVar = (varName) => getComputedStyle(document.documentElement).getPropertyValue(varName).trim();

            const meetingsBooked = 3000;
            const meetingsGoal = 3200;
            const goalPercentage = (meetingsBooked / meetingsGoal) * 100;
            
            const goalCtx = document.getElementById('goalGauge').getContext('2d');
            new Chart(goalCtx, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [goalPercentage, 100 - goalPercentage],
                        backgroundColor: [getCssVar('--primary-blue'), getCssVar('--border-color')],
                        borderWidth: 0,
                    }]
                },
                options: {
                    rotation: -90,
                    circumference: 180,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: false },
                        datalabels: {
                           formatter: (value, context) => (context.dataIndex === 0) ? meetingsBooked.toLocaleString() : '',
                           color: getCssVar('--font-color'),
                           font: { size: 36, weight: '600' }
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });

            const funnelCtx = document.getElementById('funnelChart').getContext('2d');
            new Chart(funnelCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Meetings Booked', 'Other Replies'],
                    datasets: [{
                        data: [3000, 500],
                        backgroundColor: [getCssVar('--green-color'), getCssVar('--passive-color')],
                        borderColor: getCssVar('--card-bg'),
                        borderWidth: 4,
                    }]
                },
                options: {
                    cutout: '60%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (context) => `${context.label || ''}: ${context.parsed.toLocaleString()}`
                            }
                        }
                    }
                }
            });

            const historyCtx = document.getElementById('historyChart').getContext('2d');
            const labels = ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6', 'Week 7'];
            new Chart(historyCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            type: 'line',
                            label: 'Meetings Booked',
                            data: [400, 450, 420, 500, 480, 550, 200],
                            borderColor: '#0000FF',
                            borderWidth: 2,
                            fill: false,
                            yAxisID: 'y-score',
                            pointBackgroundColor: '#0000FF',
                            pointRadius: 4,
                        },
                        // ----- STACKING ORDER FIX IS HERE -----
                         {
                            type: 'bar', label: 'No Reply', // RED is now first, so it's at the BOTTOM.
                            data: [150, 120, 140, 100, 160, 130, 90],
                            backgroundColor: getCssVar('--red-color'),
                            yAxisID: 'y-responses', stack: 'Stack 0',
                        },
                        {
                            type: 'bar', label: 'Meetings', // GREEN is now second, so it's on TOP.
                            data: [400, 450, 420, 500, 480, 550, 200],
                            backgroundColor: getCssVar('--green-color'),
                            yAxisID: 'y-responses', stack: 'Stack 0',
                        }
                    ]
                },
                options: {
                    scales: {
                        'y-score': {
                            type: 'linear', position: 'left', min: 0, max: 600,
                            grid: { drawOnChartArea: false },
                            title: { display: true, text: 'Meetings Booked' }
                        },
                        'y-responses': {
                             type: 'linear', position: 'right', stacked: true, min: 0,
                             grid: { color: getCssVar('--border-color') },
                             ticks: {
                                callback: function(value) {
                                    return value > 1000 ? `${value/1000}k` : value;
                                }
                             },
                             title: { display: true, text: 'Responses' }
                        },
                        x: { stacked: true, grid: { display: false } }
                    },
                    plugins: {
                        legend: { position: 'top', labels: { usePointStyle: true } },
                        tooltip: { mode: 'index', intersect: false }
                    }
                }
            });
        });
    </script>

</body>
</html>