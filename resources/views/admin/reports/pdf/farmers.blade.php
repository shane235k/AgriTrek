<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Farmers Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-size: 24px; font-weight: bold; color: #2f855a; margin-bottom: 5px;}
        .subtitle { color: #4a5568; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #cbd5e0; padding: 8px; text-align: left; }
        th { background-color: #f7fafc; color: #4a5568; font-weight: bold; }
        tr:nth-child(even) { background-color: #f8fafc; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">AgriTrek - Farmers Report</div>
        <div class="subtitle">Generated on: {{ date('F j, Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Farmer Name</th>
                <th>Phone Number</th>
                <th>Aadhar Number</th>
                <th>Village</th>
                <th>District</th>
                <th>Total Area (Acres)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($farmers as $farmer)
            <tr>
                <td>{{ $farmer->id }}</td>
                <td>{{ $farmer->full_name }}</td>
                <td>{{ $farmer->phone }}</td>
                <td>{{ $farmer->aadhaar_number }}</td>
                <td>{{ $farmer->village }}</td>
                <td>{{ $farmer->district }}</td>
                <td>{{ $farmer->lands->sum('area_in_acres') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
