<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Linux Mint System Monitor</title>
    <link href="bootstrap.min.css" rel="stylesheet">
    <style>
        .card { border-radius: 12px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: 0.3s; }
        .stat-value { font-size: 1.8rem; font-weight: 700; color: #2c3e50; }
        .label-text { color: #7f8c8d; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <h3 class="mb-5 text-center fw-bold">System Monitor <br><span class="text-primary">Localhost : ryuu@ryuu-R430-R480-R440:~</span></h3>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-4">
                <div class="label-text mb-1">CPU Usage</div>
                <div id="cpu_usage" class="stat-value">0%</div>
                <div class="progress mt-3" style="height: 6px;">
                    <div id="cpu_bar" class="progress-bar bg-primary" style="width: 0%"></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 text-center">
                <div class="label-text mb-1">CPU Temperature</div>
                <div id="cpu_temp" class="stat-value">--°C</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4">
                <div class="label-text mb-1">Memory Usage</div>
                <div id="mem_usage" class="stat-value">0%</div>
                <div id="mem_detail" class="text-muted small mt-1">0 / 0 MB</div>
                <div class="progress mt-3" style="height: 6px;">
                    <div id="mem_bar" class="progress-bar bg-primary" style="width: 0%"></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <div class="label-text">Processes</div>
                <div id="total_procs" class="h4 mb-0 fw-bold">0</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <div class="label-text">Battery</div>
                <div id="battery" class="h4 mb-0 fw-bold">--</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <div class="label-text">Uptime</div>
                <div id="uptime" class="small fw-bold" style="margin-top:5px">Loading...</div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateStats() {
        fetch('api.php')
            .then(res => res.json())
            .then(data => {
                document.getElementById('cpu_usage').innerText = data.cpu_usage;
                document.getElementById('cpu_bar').style.width = data.cpu_usage;
                document.getElementById('mem_bar').style.width = data.mem_usage;
                document.getElementById('cpu_temp').innerText = data.cpu_temp;
                document.getElementById('mem_usage').innerText = data.mem_usage;
                document.getElementById('mem_detail').innerText = data.mem_detail;
                document.getElementById('total_procs').innerText = data.total_procs;
                document.getElementById('battery').innerText = data.battery;
                document.getElementById('uptime').innerText = data.uptime;
            })
            .catch(err => console.error("Error fetching data:", err));
    }

    // Interval 2 detik karena di api.php ada sleep(1)
    setInterval(updateStats, 2000);
    updateStats();
</script>

</body>
</html>
