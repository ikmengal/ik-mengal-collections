let cardColor, headingColor, labelColor, shadeColor, grayColor, legendColor, borderColor;
if (isDarkStyle) {
    cardColor = config.colors_dark.cardColor;
    labelColor = config.colors_dark.textMuted;
    headingColor = config.colors_dark.headingColor;
    legendColor = config.colors_dark.bodyColor;
    borderColor = config.colors_dark.borderColor;
    shadeColor = 'dark';
    grayColor = '#5E6692'; // gray color is for stacked bar chart
} else {
    cardColor = config.colors.cardColor;
    labelColor = config.colors.textMuted;
    headingColor = config.colors.headingColor;
    legendColor = config.colors.bodyColor;
    borderColor = config.colors.borderColor;
    shadeColor = '';
    grayColor = '#817D8D';
}

function revenueReportGet(route){
    var secoundRoute = $('#budgetChart').attr('data-route');
    var type = 'route';
    $.ajax({
        type: "get",
        url: route,
        data: { type: type },
        success: function (res) {
            if (res.success == true) {
                revenueReport(res.data);
            } else {
                console.log(res.message);
            }

            if (res.data.errors && res.data.errors.length != 0) {
                var c = 0;
                $.each(res.data.errors, function (index, value) {
                    if (value && value.message && value.message != "") {
                        if(c == 0) {
                            $(".allCardsErrorBoxDiv").removeClass('d-none');
                            c++
                        }
                        $(".allCardsErrorBox").append('<li> '+value.message+' </li>');
                    }
                });
            }
        },
        error: function (xhr, status, error) {
            console.log("resolveTickets-- " + error);
        },
        complete: function(xhr, status, error) {
            if (!$(".revenue_report_spinner").hasClass("d-none")) {
                $(".revenue_report_spinner").addClass("d-none")
            }
            revenueReportBuget(secoundRoute, 'budget_chart')
        }
    });
}

function revenueReportBuget(route, type){
    var secoundRoute = $('#earning_reports').attr('data-route');
    $.ajax({
        type: "get",
        url: route,
        data: { type: type },
        success: function (res) {
            if (res.success == true) {
                revenueReportBugetSection(res.data);
            } else {
                console.log("resolveTickets-- Error");
                console.log(res.message);
            }

            if (res.data.errors && res.data.errors.length != 0) {
                var c = 0;
                $.each(res.data.errors, function (index, value) {
                    if (value && value.message && value.message != "") {
                        if(c == 0) {
                            $(".allCardsErrorBoxDiv").removeClass('d-none');
                            c++
                        }
                        $(".allCardsErrorBox").append('<li> '+value.message+' </li>');
                    }
                });
            }
        },
        error: function (xhr, status, error) {
            console.log("resolveTickets-- " + error);
        },
        complete: function(xhr, status, error) {
            earningReports(secoundRoute, 'earning_reports')
        }
    });
}

function earningReports(route, type){
    $.ajax({
        type: "get",
        url: route,
        data: { type: type },
        success: function (res) {
            if (res.success == true) {
                earningReportFunction(res.data);
            } else {
                console.log("earningReports-- Error");
                console.log(res.message);
            }
        },
        error: function (xhr, status, error) {
            console.log("earningReports-- " + error);
        },
        complete: function(xhr, status, error) {
            if (!$(".earning_reports_spinner").hasClass("d-none")) {
                $(".earning_reports_spinner").addClass("d-none")
            }
        }
    });
}

function earningReportFunction(data){
    const weeklyEarningReportsEl = document.querySelector('#weeklyEarningReports'),
        weeklyEarningReportsConfig = {
            chart: {
                height: 202,
                parentHeightOffset: 0,
                type: 'bar',
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    barHeight: '60%',
                    columnWidth: '38%',
                    startingShape: 'rounded',
                    endingShape: 'rounded',
                    borderRadius: 4,
                    distributed: true
                }
            },
            grid: {
                show: false,
                padding: {
                    top: -30,
                    bottom: 0,
                    left: -10,
                    right: -10
                }
            },
            colors: [
                config.colors_label.primary,
                config.colors_label.primary,
                config.colors_label.primary,
                config.colors_label.primary,
                config.colors.primary,
                config.colors_label.primary,
                config.colors_label.primary
            ],
            dataLabels: {
                enabled: false
            },
            series: [
                {
                    name: 'Earnings',
                    data: data.income
                }
            ],
            legend: {
                show: false
            },
            xaxis: {
                categories: data.labels,
                labels: {
                    style: {
                        colors: labelColor,
                        fontSize: '13px',
                        fontFamily: 'Public Sans'
                    }
                }
            },
            yaxis: {
                labels: {
                    show: false
                }
            },
            tooltip: {
                enabled: false
            },
            responsive: [
                {
                breakpoint: 1025,
                    options: {
                        chart: {
                            height: 199
                        }
                    }
                }
            ]
        };
    if (typeof weeklyEarningReportsEl !== undefined && weeklyEarningReportsEl !== null) {
        const weeklyEarningReports = new ApexCharts(weeklyEarningReportsEl, weeklyEarningReportsConfig);
        weeklyEarningReports.render();
    }
    document.querySelector('#earning_data').textContent = `${data.total_income}`;
    document.querySelector('#profit_data').textContent = `${data.total_profit}`;
    document.querySelector('#expense_data').textContent = `${data.total_expense}`;
}

function revenueReport(data){
    // Total Revenue Report Chart - Bar Chart //
    const totalRevenueChartEl = document.querySelector('#totalRevenueChart'),
        totalRevenueChartOptions = {
            series: [
                {
                    name: 'Earning',
                    data: data.income,
                },
                {
                    name: 'Expense',
                    data: data.expense.map(v => -v)
                }
            ],
            chart: {
                height: 365,
                parentHeightOffset: 0,
                stacked: true,
                type: 'bar',
                toolbar: { show: false }
            },
            tooltip: {
                enabled: false
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '40%',
                    borderRadius: 10,
                    startingShape: 'rounded',
                    endingShape: 'rounded'
                }
            },
            colors: [config.colors.primary, config.colors.warning],
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth',
                width: 6,
                lineCap: 'round',
                colors: [cardColor]
            },
            legend: {
                show: true,
                horizontalAlign: 'left',
                position: 'top',
                fontFamily: 'Public Sans',
                markers: {
                    height: 12,
                    width: 12,
                    radius: 12,
                    offsetX: -3,
                    offsetY: 2
                },
                labels: {
                    colors: legendColor
                },
                itemMargin: {
                    horizontal: 5
                }
            },
            grid: {
                show: false,
                padding: {
                    bottom: -8,
                    top: 20
                }
            },
            xaxis: {
                categories: data.labels,
                labels: {
                    style: {
                        fontSize: '13px',
                        colors: labelColor,
                        fontFamily: 'Public Sans'
                    }
                },
                axisTicks: {
                    show: false
                },
                axisBorder: {
                    show: false
                }
            },
            yaxis: {
                labels: {
                    offsetX: -16,
                    style: {
                        fontSize: '13px',
                        colors: labelColor,
                        fontFamily: 'Public Sans'
                    }
                },
            },
            responsive: [
                {
                    breakpoint: 1700,
                    options: {
                        plotOptions: {
                        bar: {
                            columnWidth: '43%'
                        }
                        }
                    }
                },
                {
                    breakpoint: 1441,
                    options: {
                        plotOptions: {
                        bar: {
                            columnWidth: '52%'
                        }
                        },
                        chart: {
                        height: 375
                        }
                    }
                },
                {
                    breakpoint: 1300,
                    options: {
                        plotOptions: {
                        bar: {
                            columnWidth: '62%'
                        }
                        }
                    }
                },
                {
                    breakpoint: 1025,
                    options: {
                        plotOptions: {
                        bar: {
                            columnWidth: '70%'
                        }
                        },
                        chart: {
                        height: 390
                        }
                    }
                },
                {
                    breakpoint: 991,
                    options: {
                        plotOptions: {
                        bar: {
                            columnWidth: '38%'
                        }
                        }
                    }
                },
                {
                    breakpoint: 850,
                    options: {
                        plotOptions: {
                        bar: {
                            columnWidth: '48%'
                        }
                        }
                    }
                },
                {
                    breakpoint: 449,
                    options: {
                        plotOptions: {
                        bar: {
                            columnWidth: '70%'
                        }
                        },
                        chart: {
                        height: 360
                        },
                        xaxis: {
                        labels: {
                            offsetY: -5
                        }
                        }
                    }
                },
                {
                    breakpoint: 394,
                    options: {
                        plotOptions: {
                        bar: {
                            columnWidth: '88%'
                        }
                        }
                    }
                }
            ],
            states: {
                hover: {
                    filter: {
                        type: 'none'
                    }
                },
                active: {
                    filter: {
                        type: 'none'
                    }
                }
            }
        };
    if (typeof totalRevenueChartEl !== undefined && totalRevenueChartEl !== null) {
        const totalRevenueChart = new ApexCharts(totalRevenueChartEl, totalRevenueChartOptions);
        totalRevenueChart.render();
    }
}

function revenueReportBugetSection(data){
    // Total Revenue Report Budget Line Chart //
    const budgetChartEl = document.querySelector('#budgetChart'),
        budgetChartOptions = {
            chart: {
                height: 100,
                toolbar: { show: false },
                zoom: { enabled: false },
                type: 'line'
            },
            series: [
                {
                    name: 'Last Month',
                    data: data.lastMonth
                },
                {
                    name: 'This Month',
                    data: data.thisMonth
                }
            ],
            stroke: {
                curve: 'smooth',
                dashArray: [5, 0],
                width: [1, 2]
            },
            legend: {
                show: false
            },
            colors: [borderColor, config.colors.primary],
            grid: {
                show: false,
                borderColor: borderColor,
                padding: {
                    top: -30,
                    bottom: -15,
                    left: 25
                }
            },
            markers: {
                size: 0
            },
            xaxis: {
                labels: {
                    show: false
                },
                axisTicks: {
                    show: false
                },
                axisBorder: {
                    show: false
                }
            },
            yaxis: {
                show: false
            },
            tooltip: {
                enabled: true
            }
        };
    if (typeof budgetChartEl !== undefined && budgetChartEl !== null) {
        const budgetChart = new ApexCharts(budgetChartEl, budgetChartOptions);
        budgetChart.render();
    }
}
