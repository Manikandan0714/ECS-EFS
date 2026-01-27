<?php
$db_host = getenv('DB_HOST');
$db_name = getenv('DB_NAME');
$db_user = getenv('DB_USER');
$db_pass = getenv('DB_PASS');

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db_status = "✅ Connected to database successfully!";
    $status_color = "#e8f5e9";
} catch(PDOException $e) {
    $db_status = "❌ Connection failed: " . $e->getMessage();
    $status_color = "#ffebee";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP ECS Application</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 50px;
            background: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #1976d2;
            border-bottom: 3px solid #1976d2;
            padding-bottom: 10px;
        }
        .status { 
            padding: 20px; 
            background: <?php echo $status_color; ?>; 
            border-radius: 5px;
            margin: 20px 0;
        }
        .info {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 PHP Application on AWS ECS</h1>
        
        <div class="status">
            <h2>Database Status:</h2>
            <p><?php echo $db_status; ?></p>
        </div>

        <div class="info">
            <p><span class="label">Database Host:</span> <?php echo $db_host; ?></p>
            <p><span class="label">Database Name:</span> <?php echo $db_name; ?></p>
            <p><span class="label">Server Time:</span> <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>

        <p style="text-align: center; color: #888; margin-top: 30px;">
            Deployed via AWS CodePipeline | Auto-scaling enabled
        </p>
    </div>
</body>
</html>
