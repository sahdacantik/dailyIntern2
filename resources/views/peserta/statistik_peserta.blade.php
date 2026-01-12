<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Dashboard</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        /* CSS Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: whitesmoke;
            min-height: 100vh;
            position: relative;
            padding-top: 90px; /* Space for fixed header */
        }

        /* Animated background elements */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 20%, rgba(224, 243, 248, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(175, 208, 221, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 60% 40%, rgba(199, 230, 241, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
            background: linear-gradient(135deg, #bacdd3 0%, #94bbc8 100%);
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            font-size: 20px;
            cursor: pointer;
            color: #333;
            transition: all 0.3s ease;
            padding: 10px 12px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            font-weight: bold;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.4);
            border-color: rgba(255, 255, 255, 0.6);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: black;
            text-shadow: 0 2px 4px rgba(255, 255, 255, 0.3);
        }

        /* Main Container */
        .container {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Dashboard and Charts */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            max-width: 100%;
        }

        .chart-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(175, 208, 221, 0.2);
            border: 1px solid rgba(199, 230, 241, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .chart-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #e0f3f8, #c7e6f1, #afd0dd, #bacdd3, #94bbc8);
            border-radius: 20px 20px 0 0;
        }

        .chart-container:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(175, 208, 221, 0.25);
        }

        .chart-title {
            font-size: 18px;
            font-weight: 700;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
            text-align: center;
        }

        .chart-wrapper {
            position: relative;
            height: 280px;
        }

        .chart-wrapper.small {
            height: 240px;
        }

        .chart-wrapper.pie {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pie-legend {
            margin-top: 15px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #555;
            padding: 6px 8px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .legend-item:hover {
            background: rgba(255, 255, 255, 0.8);
            transform: translateX(3px);
        }

        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        /* Loading animations */
        .chart-container {
            animation: slideInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        .chart-container:nth-child(1) { animation-delay: 0.1s; }
        .chart-container:nth-child(2) { animation-delay: 0.2s; }
        .chart-container:nth-child(3) { animation-delay: 0.3s; }
        .chart-container:nth-child(4) { animation-delay: 0.4s; }

        @keyframes slideInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }
            
            .header {
                height: 60px;
                padding: 15px 20px;
            }

            .page-title {
                font-size: 20px;
            }

            .back-btn {
                width: 36px;
                height: 36px;
                font-size: 16px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .container {
                padding: 15px;
            }

            .chart-container {
                padding: 20px;
            }

            .chart-wrapper {
                height: 240px;
            }

            .chart-wrapper.small {
                height: 200px;
            }

            .chart-wrapper.pie {
                height: 180px;
            }

            .pie-legend {
                grid-template-columns: 1fr;
            }

            .chart-title {
                font-size: 16px;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Statistik</h1>
        </div>
    </div>

    <div class="container">
        <div class="dashboard-grid">
            <div class="chart-container">
                <h3 class="chart-title">📊 Grafik Kehadiran Harian</h3>
                <div class="chart-wrapper">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>

            <div class="chart-container">
                <h3 class="chart-title">❌ Grafik Alpa Perminggu dalam 1 Bulan</h3>
                <div class="chart-wrapper small">
                    <canvas id="alpaChart"></canvas>
                </div>
            </div>

            <div class="chart-container">
                <h3 class="chart-title">📝 Grafik Izin Perminggu dalam 1 Bulan</h3>
                <div class="chart-wrapper small">
                    <canvas id="izinChart"></canvas>
                </div>
            </div>

            <div class="chart-container">
                <h3 class="chart-title">✅ Grafik Hadir Perminggu dalam 1 Bulan</h3>
                <div class="chart-wrapper pie">
                    <canvas id="hadirChart"></canvas>
                </div>
                <div class="pie-legend">
                    <div class="legend-item">
                        <div class="legend-color" style="background: linear-gradient(135deg, #e0f3f8, #c7e6f1);"></div>
                        <span>Minggu 1</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: linear-gradient(135deg, #c7e6f1, #afd0dd);"></div>
                        <span>Minggu 2</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: linear-gradient(135deg, #afd0dd, #bacdd3);"></div>
                        <span>Minggu 3</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: linear-gradient(135deg, #bacdd3, #94bbc8);"></div>
                        <span>Minggu 4</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="chartData"
        data-attendance="{{ implode(',', $attendance) }}"
        data-alpa="{{ implode(',', $alpa) }}"
        data-izin="{{ implode(',', $izin) }}"
        data-hadir="{{ implode(',', $hadir) }}">
    </div>

    <script>
        const chartEl = document.getElementById('chartData');

        const attendanceData = chartEl.dataset.attendance.split(',').map(Number);
        const alpaData = chartEl.dataset.alpa.split(',').map(Number);
        const izinData = chartEl.dataset.izin.split(',').map(Number);
        const hadirData = chartEl.dataset.hadir.split(',').map(Number);

        function navigateTo(page, event = null) {
            const routes = {
                notifikasi_peserta: '/peserta.notifikasi_peserta',
                profile_peserta: '/peserta.profile_peserta'
            };
            window.location.href = routes[page] || '/';
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Color palette matching your reference image
            const colors = {
                primary: '#e0f3f8',
                secondary: '#c7e6f1', 
                tertiary: '#afd0dd',
                quaternary: '#bacdd3',
                quinary: '#94bbc8'
            };

            // Chart 1: Grafik Kehadiran Harian (Using your color palette)
            const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
            
            const attendanceChart = new Chart(attendanceCtx, {
                type: 'bar',
                data: {
                    labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
                    datasets: [{
                        label: 'Kehadiran (%)',
                        data: [85, 92, 78, 96, 88],
                        backgroundColor: [
                            colors.primary,
                            colors.secondary,
                            colors.tertiary,
                            colors.quaternary,
                            colors.quinary
                        ],
                        borderRadius: 10,
                        borderSkipped: false,
                        barThickness: 50,
                        borderColor: 'rgba(255, 255, 255, 0.8)',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                boxWidth: 0,
                                font: { size: 13, weight: '600' },
                                color: '#555'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#333',
                            bodyColor: '#555',
                            borderColor: colors.secondary,
                            borderWidth: 1,
                            cornerRadius: 10,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                stepSize: 25,
                                color: '#666',
                                font: { weight: '500', size: 11 },
                                callback: function(value) {
                                    return value + '%';
                                }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                lineWidth: 1
                            },
                            border: { display: false }
                        },
                        x: {
                            ticks: {
                                color: '#666',
                                font: { weight: '600', size: 11 }
                            },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });

            // Chart 2: Grafik Alpa Perminggu (Red shades)
            const alpaCtx = document.getElementById('alpaChart').getContext('2d');
            
            const alpaChart = new Chart(alpaCtx, {
                type: 'bar',
                data: {
                    labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
                    datasets: [{
                        label: 'Alpa',
                        data: alpaData, // <-- dari controller
                        backgroundColor: ['#ff6b6b', '#ff5252', '#f43f5e', '#e11d48'],
                        borderRadius: 8,
                        borderSkipped: false,
                        barThickness: 40,
                        borderColor: 'rgba(255, 255, 255, 0.8)',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                boxWidth: 12,
                                font: { size: 13, weight: '600' },
                                color: '#555'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#333',
                            bodyColor: '#555',
                            borderColor: '#f43f5e',
                            borderWidth: 1,
                            cornerRadius: 10
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 5,
                            ticks: {
                                stepSize: 1,
                                color: '#666',
                                font: { weight: '500', size: 11 }
                            },
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            border: { display: false }
                        },
                        x: {
                            ticks: {
                                color: '#666',
                                font: { size: 10, weight: '600' }
                            },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });

            // Chart 3: Grafik Izin Perminggu (Orange shades)
            const izinCtx = document.getElementById('izinChart').getContext('2d');
            
            const izinChart = new Chart(izinCtx, {
                type: 'bar',
                data: {
                    labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
                    datasets: [{
                        label: 'Izin',
                        data: [1, 2, 0, 3],
                        backgroundColor: ['#fbbf24', '#f59e0b', '#d97706', '#b45309'],
                        borderRadius: 8,
                        borderSkipped: false,
                        barThickness: 40,
                        borderColor: 'rgba(255, 255, 255, 0.8)',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                boxWidth: 12,
                                font: { size: 13, weight: '600' },
                                color: '#555'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#333',
                            bodyColor: '#555',
                            borderColor: '#f59e0b',
                            borderWidth: 1,
                            cornerRadius: 10
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 4,
                            ticks: {
                                stepSize: 1,
                                color: '#666',
                                font: { weight: '500', size: 11 }
                            },
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            border: { display: false }
                        },
                        x: {
                            ticks: {
                                color: '#666',
                                font: { size: 10, weight: '600' }
                            },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });

            // Chart 4: Grafik Hadir Perminggu (Using your color palette)
            const hadirCtx = document.getElementById('hadirChart').getContext('2d');
            const hadirChart = new Chart(hadirCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
                    datasets: [{
                        data: [28, 24, 26, 22],
                        backgroundColor: [colors.primary, colors.secondary, colors.tertiary, colors.quaternary],
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverBorderWidth: 5,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#333',
                            bodyColor: '#555',
                            borderColor: colors.secondary,
                            borderWidth: 1,
                            cornerRadius: 10,
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.parsed + ' hari';
                                }
                            }
                        }
                    },
                    animation: {
                        animateRotate: true,
                        duration: 1500
                    }
                }
            });

            // Add smooth interaction effects
            document.querySelectorAll('.back-btn').forEach(el => {
                el.addEventListener('mousedown', function() {
                    this.style.transform = 'scale(0.95)';
                });
                el.addEventListener('mouseup', function() {
                    this.style.transform = '';
                });
                el.addEventListener('mouseleave', function() {
                    this.style.transform = '';
                });
            });
        });
    </script>
</body>
</html>