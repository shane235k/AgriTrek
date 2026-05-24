<?php

return [

    'api_key' => env('OPENWEATHER_API_KEY'),
    'base_url' => env('OPENWEATHER_BASE_URL', 'https://api.openweathermap.org'),
    'units' => 'metric',
    'cache_ttl' => (int) env('WEATHER_CACHE_TTL', 3600),
    'default_district' => env('WEATHER_DEFAULT_DISTRICT', 'Pune'),
    'sync_district_limit' => (int) env('WEATHER_SYNC_DISTRICT_LIMIT', 15),

    'thresholds' => [
        'heavy_rain_mm' => 50,
        'drought_temp_c' => 38,
        'drought_humidity' => 35,
        'flood_rain_mm' => 80,
        'high_uv' => 8,
        'strong_wind_kmh' => 50,
        'storm_wind_kmh' => 70,
        'heatwave_temp_c' => 40,
    ],

    'district_coordinates' => [
        'Pune' => ['lat' => 18.5204, 'lon' => 73.8567],
        'Mumbai' => ['lat' => 19.0760, 'lon' => 72.8777],
        'Nagpur' => ['lat' => 21.1458, 'lon' => 79.0882],
        'Nashik' => ['lat' => 19.9975, 'lon' => 73.7898],
        'Aurangabad' => ['lat' => 19.8762, 'lon' => 75.3433],
        'Kolhapur' => ['lat' => 16.7050, 'lon' => 74.2433],
        'Satara' => ['lat' => 17.6805, 'lon' => 74.0183],
        'Sangli' => ['lat' => 16.8524, 'lon' => 74.5815],
        'Solapur' => ['lat' => 17.6599, 'lon' => 75.9064],
        'Ahmednagar' => ['lat' => 19.0948, 'lon' => 74.7480],
        'Delhi' => ['lat' => 28.7041, 'lon' => 77.1025],
        'Bangalore' => ['lat' => 12.9716, 'lon' => 77.5946],
        'Hyderabad' => ['lat' => 17.3850, 'lon' => 78.4867],
        'Chennai' => ['lat' => 13.0827, 'lon' => 80.2707],
        'Lucknow' => ['lat' => 26.8467, 'lon' => 80.9462],
        'Jaipur' => ['lat' => 26.9124, 'lon' => 75.7873],
        'Bhopal' => ['lat' => 23.2599, 'lon' => 77.4126],
        'Patna' => ['lat' => 25.5941, 'lon' => 85.1376],
        'Kolkata' => ['lat' => 22.5726, 'lon' => 88.3639],
        'Indore' => ['lat' => 22.7196, 'lon' => 75.8577],
        'Mandi' => ['lat' => 31.5892, 'lon' => 76.9182],
        'Chamba' => ['lat' => 32.5534, 'lon' => 76.1258],
        'Shimla' => ['lat' => 31.1048, 'lon' => 77.1734],
        'Kangra' => ['lat' => 32.0998, 'lon' => 76.2691],
        'Solan' => ['lat' => 30.9045, 'lon' => 77.0967],
    ],

];
