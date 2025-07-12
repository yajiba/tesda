// Initialize charts with data
function initializeCharts(data) {
    console.log('Initializing charts with data:', data);

    try {
        // Assessment Trend Chart (Performance Trend)
        const assessmentTrendChart = new ApexCharts(document.querySelector("#performance_trend_chart"), {
            series: data.performance_trend,
            chart: {
                type: 'line',
                height: 350,
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: false,
                        zoom: false,
                        zoomin: false,
                        zoomout: false,
                        pan: false,
                        reset: false
                    }
                },
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800
                }
            },
            stroke: {
                curve: 'smooth',
                width: [3, 3],
                dashArray: [0, 0]
            },
            colors: ['#1BC5BD', '#F64E60'],
            xaxis: {
                categories: data.months || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                labels: {
                    style: {
                        fontSize: '12px',
                        fontFamily: 'Poppins'
                    }
                },
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                }
            },
            yaxis: {
                labels: {
                    style: {
                        fontSize: '12px',
                        fontFamily: 'Poppins'
                    }
                }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'center',
                floating: true,
                offsetY: -25,
                offsetX: -5,
                markers: {
                    width: 10,
                    height: 10,
                    strokeWidth: 0,
                    radius: 12
                }
            },
            markers: {
                size: 5,
                hover: {
                    size: 7
                }
            },
            grid: {
                borderColor: '#f1f1f1',
                padding: {
                    top: 40
                }
            },
            tooltip: {
                shared: true,
                intersect: false,
                y: {
                    formatter: function (y) {
                        if(typeof y !== "undefined") {
                            return y.toFixed(0) + " assessments";
                        }
                        return y;
                    }
                }
            }
        });
        assessmentTrendChart.render();
        console.log('Assessment trend chart rendered');

        // Competency Distribution Chart (Status Distribution)
        const competencyChart = new ApexCharts(document.querySelector("#status_distribution_chart"), {
            series: data.status_distribution,
            chart: {
                type: 'donut',
                height: 350,
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: false,
                        zoom: false,
                        zoomin: false,
                        zoomout: false,
                        pan: false,
                        reset: false
                    }
                },
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800,
                    animateGradually: {
                        enabled: true,
                        delay: 150
                    },
                    dynamicAnimation: {
                        enabled: true,
                        speed: 350
                    }
                }
            },
            labels: ['Competent', 'Not Yet Competent'],
            colors: ['#1BC5BD', '#F64E60'],
            legend: {
                position: 'bottom',
                horizontalAlign: 'center',
                markers: {
                    width: 10,
                    height: 10,
                    strokeWidth: 0,
                    radius: 12
                },
                itemMargin: {
                    horizontal: 10,
                    vertical: 10
                }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '22px',
                                fontFamily: 'Poppins',
                                color: undefined,
                                offsetY: -10
                            },
                            value: {
                                show: true,
                                fontSize: '16px',
                                fontFamily: 'Poppins',
                                color: undefined,
                                offsetY: 16,
                                formatter: function (val) {
                                    return val
                                }
                            },
                            total: {
                                show: true,
                                label: 'Total Assessments',
                                color: '#373d3f',
                                fontSize: '16px',
                                fontFamily: 'Poppins',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                }
                            }
                        }
                    }
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function (val, opts) {
                    const total = opts.w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                    const percent = ((val / total) * 100).toFixed(1);
                    return percent + '%';
                },
                style: {
                    fontSize: '14px',
                    fontFamily: 'Poppins',
                    fontWeight: '500'
                },
                dropShadow: {
                    enabled: false
                }
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: function(value) {
                        return value + ' students';
                    }
                }
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        height: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        });
        competencyChart.render();
        console.log('Competency distribution chart rendered');

        // Monthly Volume Chart
        const monthlyVolumeChart = new ApexCharts(document.querySelector("#monthly_volume_chart"), {
            series: [{
                name: 'Assessments',
                data: data.monthly_volume
            }],
            chart: {
                type: 'bar',
                height: 300,
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: false,
                        zoom: false,
                        zoomin: false,
                        zoomout: false,
                        pan: false,
                        reset: false
                    }
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                    endingShape: 'rounded',
                    borderRadius: 4
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: data.months || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                labels: {
                    style: {
                        fontSize: '12px',
                        fontFamily: 'Poppins'
                    }
                }
            },
            yaxis: {
                title: {
                    text: 'Number of Assessments'
                },
                labels: {
                    style: {
                        fontSize: '12px',
                        fontFamily: 'Poppins'
                    }
                }
            },
            fill: {
                opacity: 1,
                colors: ['#8950FC']
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return val + " assessments"
                    }
                }
            }
        });
        monthlyVolumeChart.render();
        console.log('Monthly volume chart rendered');

        // Student Success Chart
        const studentSuccessChart = new ApexCharts(document.querySelector("#student_success_chart"), {
            series: data.student_success,
            chart: {
                type: 'pie',
                height: 250,
                toolbar: {
                    show: true,
                    tools: {
                        download: true,
                        selection: false,
                        zoom: false,
                        zoomin: false,
                        zoomout: false,
                        pan: false,
                        reset: false
                    }
                }
            },
            labels: ['Competent', 'Not Yet Competent'],
            colors: ['#1BC5BD', '#F64E60'],
            legend: {
                position: 'bottom',
                horizontalAlign: 'center',
                markers: {
                    width: 10,
                    height: 10,
                    strokeWidth: 0,
                    radius: 12
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function (val, opts) {
                    const total = opts.w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                    const percent = ((val / total) * 100).toFixed(1);
                    return percent + '%';
                }
            }
        });
        studentSuccessChart.render();
        console.log('Student success chart rendered');

        // Update KPIs
        if (data.kpis) {
            document.querySelector('[data-kpi="completion_rate"]').textContent = data.kpis.completion_rate + '%';
            document.querySelector('[data-kpi="competency_rate"]').textContent = data.kpis.competency_rate + '%';
            document.querySelector('[data-kpi="avg_completion_time"]').textContent = data.kpis.avg_completion_time + ' days';
            document.querySelector('[data-kpi="active_qualifications"]').textContent = data.kpis.active_qualifications;
        }

        // Update Student Stats
        if (data.student_stats) {
            document.querySelector('[data-student-stat="total_students"]').textContent = data.student_stats.total;
            document.querySelector('[data-student-stat="competent_students"]').textContent = data.student_stats.competent;
            document.querySelector('[data-student-stat="not_competent_students"]').textContent = data.student_stats.not_competent;
            document.querySelector('[data-student-stat="pending_students"]').textContent = data.student_stats.pending;
        }

    } catch (error) {
        console.error('Error initializing charts:', error);
    }
}

// Handle filter changes
document.addEventListener('DOMContentLoaded', function() {
    console.log('Analytics.js loaded');
    const generateReportBtn = document.getElementById('generate_report');
    if (generateReportBtn) {
        // Initial load of charts
        generateReportBtn.click();

        generateReportBtn.addEventListener('click', function() {
            const semester = document.getElementById('semester_filter').value;
            const schoolYear = document.getElementById('school_year_filter').value;
            const reportType = document.getElementById('report_type').value;

            console.log('Generating report with filters:', { semester, schoolYear, reportType });

            // Show loading state
            generateReportBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Generating...';
            generateReportBtn.disabled = true;

            // Show loading spinners in chart containers
            document.querySelectorAll('.spinner').forEach(spinner => {
                spinner.style.display = 'block';
            });

            // Make an AJAX call to get updated data
            fetch(`/assessor/analytics/data?semester=${encodeURIComponent(semester)}&school_year=${encodeURIComponent(schoolYear)}&report_type=${encodeURIComponent(reportType)}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Received updated data:', data);
                    initializeCharts(data);

                    // Hide loading spinners
                    document.querySelectorAll('.spinner').forEach(spinner => {
                        spinner.style.display = 'none';
                    });

                    // Reset button
                    generateReportBtn.innerHTML = '<i class="fas fa-chart-bar mr-2"></i>Generate Report';
                    generateReportBtn.disabled = false;
                })
                .catch(error => {
                    console.error('Error fetching analytics data:', error);
                    // Reset button
                    generateReportBtn.innerHTML = '<i class="fas fa-chart-bar mr-2"></i>Generate Report';
                    generateReportBtn.disabled = false;
                    // Hide loading spinners
                    document.querySelectorAll('.spinner').forEach(spinner => {
                        spinner.style.display = 'none';
                    });
                    // Show error message to user
                    alert('Error loading analytics data. Please try again.');
                });
        });
    }
});
