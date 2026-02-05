<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once("classes/cls-sample.php");

    if (!isset($_SESSION['ifg_admin'])) {
        header("Location: login.php");
        exit;
    }

    $obj_sample = new Sample();
    $conn = $obj_sample->getConnectionObj();
    
    $insid = $_POST['reportId'];
    $report_title = $_POST['report_title'];

    if (
        (isset($_POST['europec']) && !empty($_POST['europec'])) ||
        (isset($_POST['northAmericac']) && !empty($_POST['northAmericac'])) ||
        (isset($_POST['lac']) && !empty($_POST['lac'])) ||
        (isset($_POST['meac']) && !empty($_POST['meac'])) ||
        (isset($_POST['asiaPacificc']) && !empty($_POST['asiaPacificc'])) ||
        (isset($_POST['countrySpecific']) && !empty($_POST['countrySpecific']))
    ) {
        $selectedColors_1 = $_POST['europec'] ?? [];
        $selectedColors_2 = $_POST['northAmericac'] ?? [];
        $selectedColors_3 = $_POST['lac'] ?? [];
        $selectedColors_4 = $_POST['asiaPacificc'] ?? [];
        $selectedColors_5 = $_POST['meac'] ?? [];

        $asia = $_POST['asiaPacific'] ?? [];
        $europe = $_POST['europe'] ?? [];
        $amerca = $_POST['northAmerica'] ?? [];
        $la = $_POST['la'] ?? [];
        $mea = $_POST['mea'] ?? [];
        $countrySpecific = $_POST['countrySpecific'] ?? 0;
        print_r($countrySpecific);

        $asiaPacificcDescription = ($_POST['asiaPacificcDescription'] ?? '');
        $europecDescription = ($_POST['europecDescription'] ?? '');
        $northAmericacDescription = ($_POST['northAmericacDescription'] ?? '');
        $lacDescription = ($_POST['lacDescription'] ?? '');
        $meacDescription = ($_POST['meacDescription'] ?? '');
        
        $asiaPacificcMetaTitle = ($_POST['asiaPacificcMetaTitle'] ?? '');
        $europecMetaTitle = ($_POST['europecMetaTitle'] ?? '');
        $northAmericacMetaTitle = ($_POST['northAmericacMetaTitle'] ?? '');
        $lacMetaTitle = ($_POST['lacMetaTitle'] ?? '');
        $meacMetaTitle = ($_POST['meacMetaTitle'] ?? '');
        
        $asiaPacificcMetaDescription = ($_POST['asiaPacificcMetaDescription'] ?? '');
        $europecMetaDescription = ($_POST['europecMetaDescription'] ?? '');
        $northAmericacMetaDescription = ($_POST['northAmericacMetaDescription'] ?? '');
        $lacMetaDescription = ($_POST['lacMetaDescription'] ?? '');
        $meacMetaDescription = ($_POST['meacMetaDescription'] ?? '');

        // Use these sanitized descriptions when inserting into your database
        $insert_dataRegional['asiaPacificcDescription'] = $asiaPacificcDescription;
        $insert_dataRegional['europecDescription'] = $europecDescription;
        $insert_dataRegional['northAmericacDescription'] = $northAmericacDescription;
        $insert_dataRegional['lacDescription'] = $lacDescription;
        $insert_dataRegional['meacDescription'] = $meacDescription;
        
        $insert_dataRegional['asiaPacificcMetaTitle'] = $asiaPacificcMetaTitle;
        $insert_dataRegional['europecMetaTitle'] = $europecMetaTitle;
        $insert_dataRegional['northAmericacMetaTitle'] = $northAmericacMetaTitle;
        $insert_dataRegional['lacMetaTitle'] = $lacMetaTitle;
        $insert_dataRegional['meacMetaTitle'] = $meacMetaTitle;
        
        $insert_dataRegional['asiaPacificcMetaDescription'] = $asiaPacificcMetaDescription;
        $insert_dataRegional['europecMetaDescription'] = $europecMetaDescription;
        $insert_dataRegional['northAmericacMetaDescription'] = $northAmericacMetaDescription;
        $insert_dataRegional['lacMetaDescription'] = $lacMetaDescription;
        $insert_dataRegional['meacMetaDescription'] = $meacMetaDescription;

        // Insert Regional Data
        $insert_dataRegional['sampleId'] = $insid;
        $insert_dataRegional['asiaPacificc'] = implode(', ', $selectedColors_4);
        $insert_dataRegional['europec'] = implode(', ', $selectedColors_1);
        $insert_dataRegional['northAmericac'] = implode(', ', $selectedColors_2);
        $insert_dataRegional['lac'] = implode(', ', $selectedColors_3);
        $insert_dataRegional['meac'] = implode(', ', $selectedColors_5);

        $insert_dataRegional['asiaPacific'] = implode(', ', $asia);
        $insert_dataRegional['europe'] = implode(', ', $europe);
        $insert_dataRegional['northAmerica'] = implode(', ', $amerca);
        $insert_dataRegional['la'] = implode(', ', $la);
        $insert_dataRegional['mea'] = implode(', ', $mea);
        $insert_dataRegional['countrySpecefic'] = $countrySpecific;

        $insert_dataRegional['status'] = "Active";
        $insert_dataRegional['created_at'] = date("Y-m-d h:i:s");
        $insert_dataRegional['updated_at'] = date("Y-m-d h:i:s");
        $regionalsId = $obj_sample->insertRegional($insert_dataRegional, 0);
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode($insid);
        
    }else if (isset($_POST['allCountries']) && !empty($_POST['allCountries'])) {
       
        $selectedCountries = $_POST['allCountries'] ?? [];
        
        $insert_dataCountry = [];
        $insert_dataCountry['sampleId'] = $insid;

        $countryMetaData = [];
        
        foreach ($selectedCountries as $country) {
            
            $metaTitle = $_POST['metaTitle'][$country] ?? '';
            $metaDescription = $_POST['metaDescription'][$country] ?? '';
            $countryDescription = $_POST['countryDescription'][$country] ?? '';

            $countryMetaData[$country] = [
                'metaTitle' => $metaTitle,
                'metaDescription' => $metaDescription,
                'countryDescription' => $countryDescription
            ];
        }
        
        $insert_dataCountry['countryDescription'] = json_encode($countryMetaData);
        $insert_dataCountry['country'] = implode(', ', $selectedCountries);
        $insert_dataCountry['status'] = "Active"; 
        $insert_dataCountry['created_at'] = date("Y-m-d H:i:s");
        $insert_dataCountry['updated_at'] = date("Y-m-d H:i:s");

        $countryId = $obj_sample->insertCountries($insert_dataCountry, 0);
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode($insid); 
    }

} else {
    echo "Data Not Found";
}

?>