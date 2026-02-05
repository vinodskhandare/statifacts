<?php

// $ipAddress = $_SERVER['REMOTE_ADDR']; 
// //$ipAddress = '8.8.8.8'; 

// $accessKey = 'e478b6d93048855cba80e97649d67d8c'; 

// $apiUrl = "https://api.ipstack.com/{$ipAddress}?access_key={$accessKey}";

// $ch = curl_init();

// curl_setopt($ch, CURLOPT_URL, $apiUrl);
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

// $response = curl_exec($ch);

// //echo $response;

// if (curl_errno($ch)) {
//   // echo "Error: " . curl_error($ch);
// } else {
  
//     $data = json_decode($response, true);
    
//     if (json_last_error() === JSON_ERROR_NONE) {
        
//         $countryCode = $data['country_code'] ?? ''; 
        
//       // echo "Country Code: " . $countryCode . "<br>";
//         if ($countryCode === 'IN') {
//           //  echo "Sorry, this content is not available in India.";
//         } else {
//           //  echo "Welcome! Content is available for your location.";
//         }
//     } else {
//         echo "Error decoding JSON response.";
//     }
// }

// curl_close($ch);


function get_client_country_name() {
   $client_ip = $_SERVER['REMOTE_ADDR'];
   // $client_ip ='118.200.1.1'; 
    // Using ip-api.com to get location based on IP
    $url = "http://ip-api.com/json/{$client_ip}?fields=status,country";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $location_data = json_decode($response, true);
    
    // Check if the request was successful and return the country name
    if ($location_data['status'] === 'success' && !empty($location_data['country'])) {
        return $location_data['country']; // Full country name
    }
    
    return null; // Return null if no country is detected
}

$detected_country_name = get_client_country_name(); 

 //echo "Country Name: " . $detected_country_name . "<br>"; 
 ?>
