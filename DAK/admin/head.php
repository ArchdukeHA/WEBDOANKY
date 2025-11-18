<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Responsive Bootstrap Advance Admin Template</title>
    <style>
        /* Style for table action buttons */
        .table a {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 4px;
            display: inline-block;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: 'Open Sans', sans-serif;
        }

        /* Delete button styling to match index.php */
        .table a[href*="delete.php"] {
            background-color: #dc3545;
            color: white;
        }

        .table a[href*="delete.php"]:hover {
            background-color: #c82333;
            color: white;
        }

        /* Update button styling to match index.php */
        .table a[href*="update.php"] {
            background-color: #007bff;
            color: white;
        }

        .table a[href*="update.php"]:hover {
            background-color: #0069d9;
            color: white;
        }

        /* Optional: Add some spacing between buttons */
        .table td:last-child {
            text-align: center;
            min-width: 120px;
        }

        /* Background color to match index.php */
        body {
            background-color: #f8f9fa;
            font-family: 'Open Sans', sans-serif;
        }
    </style>

    <!-- BOOTSTRAP STYLES (unchanged to preserve layout) -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONTAWESOME STYLES (unchanged to preserve layout) -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM BASIC STYLES (unchanged to preserve layout) -->
    <link href="assets/css/basic.css" rel="stylesheet" />
    <!-- CUSTOM MAIN STYLES (unchanged to preserve layout) -->
    <link href="assets/css/custom.css" rel="stylesheet" />
    <!-- GOOGLE FONTS (updated to match index.php) -->
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700' rel='stylesheet' type='text/css' />
</head>