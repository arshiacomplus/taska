$(document).ready(function() {

    const chartElement = $("#weeklyActivityChart");

    // اگر عنصر نمودار در صفحه وجود نداشت، ادامه نده
    if (chartElement.length === 0) {
        return;
    }

    // خواندن داده‌های سری نمودار از دیتا-اتریبیوت
    const seriesData = chartElement.data("series");
    
    // خواندن لیبل‌های ترجمه شده (روزهای هفته) از دیتا-اتریبیوت جدید
    const labelData = chartElement.data("labels");

    var options = {
        series: seriesData,
        chart: {
            height: 350,
            type: 'area',
            fontFamily: 'Vazirmatn, sans-serif', // فونت وزیرمتن برای فارسی عالیه
            toolbar: {
                show: false
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth'
        },
        xaxis: {
            // به جای آرایه ثابت، از متغیر labelData که از HTML خوندیم استفاده می‌کنیم
            categories: labelData 
        },
        // برای اینکه نمودار در حالت انگلیسی (LTR) هم درست نمایش داده بشه
        // بهتره tooltip رو هم تنظیم کنیم
        tooltip: {
            x: {
                format: 'dd/MM/yy HH:mm' // این فرمت رو می‌تونی تغییر بدی
            },
            y: {
                // این تابع باعث می‌شه که در حالت فارسی، لیبل سمت راست عدد قرار بگیره
                formatter: function (val) {
                    // چک می‌کنیم که آیا جهت صفحه راست به چپ است یا نه
                    const isRTL = document.documentElement.dir === 'rtl';
                    if (isRTL) {
                        return val + " " + "مورد"; // می‌تونی "مورد" رو هم از فایل زبان بخونی
                    } else {
                        return val + " " + "items";
                    }
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#weeklyActivityChart"), options);
    chart.render();
});