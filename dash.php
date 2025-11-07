<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weekly Profit</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header>
        <h1>Weekly Profit</h1>
    </header>
    <nav>
        <!-- Your navigation links -->
    </nav>
    <div class="container">
        <h2>Weekly Profit</h2>
        <canvas id="weeklyProfitChart"></canvas>
    </div>

    <script>
        // Sample PHP code to fetch weekly profit data from the database
        <?php
        // Fetch weekly profit data from the database
        // Sample data for demonstration purposes
        $weeklyProfitData = array(
            array("week" => "Week 1", "profit" => 500),
            array("week" => "Week 2", "profit" => 750),
            array("week" => "Week 3", "profit" => 1000),
            // Add more data here
        );
        ?>

        // JavaScript code to create the graph using Chart.js
        var ctx = document.getElementById('weeklyProfitChart').getContext('2d');
        var weeklyProfitChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [<?php foreach ($weeklyProfitData as $week) echo "'" . $week['week'] . "',"; ?>],
                datasets: [{
                    label: 'Weekly Profit',
                    data: [<?php foreach ($weeklyProfitData as $week) echo $week['profit'] . ","; ?>],
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
