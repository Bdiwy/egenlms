/**
 * Academy Dashboard charts and datatable
 */

'use strict';

// Hour pie chart

(function () {
    let labelColor, headingColor, borderColor;

    if (isDarkStyle) {
        labelColor = config.colors_dark.textMuted;
        headingColor = config.colors_dark.headingColor;
        borderColor = config.colors_dark.borderColor;
    } else {
        labelColor = config.colors.textMuted;
        headingColor = config.colors.headingColor;
        borderColor = config.colors.borderColor;
    }

    // Donut Chart Colors
    const chartColors = {
        donut: {
            series1: '#71dd37e8',
            series2: '#71dd37bf',
            series3: config.colors.success,
            series4: '#71dd3799',
            series5: '#71dd3766',
            series6: '#71dd3733'
        }
    };

    const leadsReportChartEl = document.querySelector('#leadsReportChart'),
        leadsReportChartConfig = {
            chart: {
                height: 157,
                width: 130,
                parentHeightOffset: 0,
                type: 'donut'
            },
            labels: ['1h', '2h', '3h', '4h', '5h', '6h'],
            series: [1, 2, 3, 4, 5, 6],
            colors: [
                chartColors.donut.series1,
                chartColors.donut.series2,
                chartColors.donut.series3,
                chartColors.donut.series4,
                chartColors.donut.series5,
                chartColors.donut.series6
            ],
            stroke: {
                width: 0
            },
            dataLabels: {
                enabled: false,
                formatter: function (val, opt) {
                    return parseInt(val) + '%';
                }
            },
            legend: {
                show: false
            },
            tooltip: {
                theme: false
            },
            grid: {
                padding: {
                    top: 0
                }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '75%',
                        labels: {
                            show: true,
                            value: {
                                fontSize: '1.5rem',
                                fontFamily: 'Public Sans',
                                color: headingColor,
                                fontWeight: 500,
                                offsetY: -15,
                                formatter: function (val) {
                                    return parseInt(val) + '%';
                                }
                            },
                            name: {
                                offsetY: 20,
                                fontFamily: 'Public Sans'
                            },
                            total: {
                                show: true,
                                fontSize: '.7rem',
                                label: 'Total',
                                color: labelColor,
                                formatter: function (w) {
                                    return '231h';
                                }
                            }
                        }
                    }
                }
            }
        };
    if (typeof leadsReportChartEl !== undefined && leadsReportChartEl !== null) {
        const leadsReportChart = new ApexCharts(leadsReportChartEl, leadsReportChartConfig);
        leadsReportChart.render();
    }


    //radial Barchart

})();
