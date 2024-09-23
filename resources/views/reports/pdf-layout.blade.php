<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title')
    </title>

    <style>
        .list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background-color: #fff;
            border-radius: 50%;
            margin-right: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .icon i {
            font-size: 24px;
            color: #333;
        }

        .title {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        .description {
            margin: 5px 0 0 0;
            font-size: 14px;
            color: #999;
        }

        /* set border-collapse to collapse to remove spaces between cells */
        .data-table {
            border-collapse: collapse;
            width: 100%;
        }

        /* add a blue color scheme */
        .data-table {
            background-color: #EAF4F7;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        /* add styling for table headers */
        .data-table th {
            background-color: #0288D1;
            color: #FFFFFF;
            font-weight: bold;
            padding: 10px;
            text-align: left;
            text-transform: uppercase;
            border: none;
        }

        /* add hover effect to table rows */
        .data-table tbody tr:hover {
            background-color: #B0D4F2;
        }

        /* add styling for table cells */
        .data-table td {
            color: #1E1E1E;
            padding: 10px;
            border: none;
            border-bottom: 1px solid #DDDDDD;
            text-align: left;
        }

        /* add alternating row colors */
        .data-table tbody tr:nth-child(even) {
            background-color: #FFFFFF;
        }

        .data-table td:last-child {
            text-align: left;
        }
        .alert {
            padding: 20px;
            background-color: #e8d544;
            color: white;
        }

        .closebtn {
            margin-left: 15px;
            color: white;
            font-weight: bold;
            float: right;
            font-size: 22px;
            line-height: 20px;
            cursor: pointer;
            transition: 0.3s;
        }
        .timeline {
            position: relative;
            margin: 0 auto;
            max-width: 800px;
            background-color: #d2dde0; /* light blue */
        }

        .timeline-event {
            position: relative;
            padding: 40px 0;
            background-color: #fff; /* white */
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .timeline-date {
            position: absolute;
            top: 0;
            left: 0;
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }

        .timeline-content {
            position: relative;
            margin-left: 50px;
        }

        .timeline-content h3 {
            font-size: 20px;
            font-weight: bold;
            margin-top: 0;
            margin-bottom: 10px;
        }

        .timeline-content p {
            font-size: 16px;
            margin-top: 0;
        }

        .cool-list {
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .cool-list li {
            background-color: #f2f2f2;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 10px;
            width: calc(33.33% - 10px);
            margin-bottom: 20px;
        }

        .card {
            background-color: #fff;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            padding: 20px;
            width: 300px;
            height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
        }
        h1 {
            font-size: 28px;
            color: #333;
            margin-top: 0;
        }
        p {
            font-size: 18px;
            color: #666;
            line-height: 1.5;
            text-align: center;
            margin: 0;
        }
        button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>

</head>
<body>


@yield('content')
</body>
</html>
