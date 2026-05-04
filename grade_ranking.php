<?php

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$grade = isset($_POST['grade']) ? intval($_POST['grade']) : null;
$rank = '';
$imageUrl = '0.png';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($grade >= 93) {
        $rank = 'A';
        $imageUrl = $grade === 100 ? '100.png' : '90.jpg';
    } elseif ($grade >= 90) {
        $rank = 'A-';
        $imageUrl = '90.jpg';
    } elseif ($grade >= 87) {
        $rank = 'B+';
        $imageUrl = '90.jpg';
    } elseif ($grade >= 83) {
        $rank = 'B';
        $imageUrl = '90.jpg';
    } elseif ($grade >= 80) {
        $rank = 'B-';
        $imageUrl = '90.jpg';
    } elseif ($grade >= 77) {
        $rank = 'C+';
        $imageUrl = '70.jpg';
    } elseif ($grade >= 73) {
        $rank = 'C';
        $imageUrl = '70.jpg';
    } elseif ($grade >= 70) {
        $rank = 'C-';
        $imageUrl = '70.jpg';
    } elseif ($grade == 67) {
        $rank = 'D+';
        $imageUrl = '67.gif';
    } elseif ($grade >= 63) {
        $rank = 'D';
        $imageUrl = '0.png';
    } elseif ($grade >= 60) {
        $rank = 'D-';
        $imageUrl = '0.png';
    } else {
        $rank = 'F';
        $imageUrl = '0.png';
    }
}

echo "<!DOCTYPE html>\n";
echo "<html>\n";
echo "<head>\n";
echo "    <title>Grade Ranking</title>\n";
echo "    <style>\n";
echo "        body {\n";
echo "            font-family: Arial;\n";
echo "            background-color: #f4f4f4;\n";
echo "            padding: 20px;\n";
echo "        }\n";
echo "        .page {\n";
echo "            max-width: 900px;\n";
echo "            margin: auto;\n";
echo "            background: white;\n";
echo "            border: 2px solid #7fbf7f;\n";
echo "            padding: 20px;\n";
echo "        }\n";
echo "        .header {\n";
echo "            margin-bottom: 20px;\n";
echo "        }\n";
echo "        .form-row {\n";
echo "            display: flex;\n";
echo "            gap: 10px;\n";
echo "            flex-wrap: wrap;\n";
echo "            margin-bottom: 20px;\n";
echo "        }\n";
echo "        input {\n";
echo "            flex: 1 1 200px;\n";
echo "            padding: 10px;\n";
echo "            border: 1px solid #ccc;\n";
echo "            border-radius: 6px;\n";
echo "        }\n";
echo "        button {\n";
echo "            padding: 10px 20px;\n";
echo "            border: none;\n";
echo "            background-color: #3b5f91;\n";
echo "            color: white;\n";
echo "            border-radius: 6px;\n";
echo "            cursor: pointer;\n";
echo "        }\n";
echo "        .result {\n";
echo "            display: flex;\n";
echo "            gap: 20px;\n";
echo "            align-items: center;\n";
echo "            border: 2px solid #7fbf7f;\n";
echo "            padding: 20px;\n";
echo "            margin-top: 20px;\n";
echo "        }\n";
echo "        .result-left {\n";
echo "            flex: 2;\n";
echo "            display: flex;\n";
echo "            flex-wrap: wrap;\n";
echo "            gap: 20px;\n";
echo "            align-items: center;\n";
echo "        }\n";
echo "        .name-box {\n";
echo "            flex: 1 1 100%;\n";
echo "            border: 2px solid #7fbf7f;\n";
echo "            padding: 15px;\n";
echo "            font-size: 16px;\n";
echo "            text-align: center;\n";
echo "        }\n";
echo "        .score-box {\n";
echo "            width: 120px;\n";
echo "            border: 2px solid #7fbf7f;\n";
echo "            padding: 15px;\n";
echo "            text-align: center;\n";
echo "            font-size: 18px;\n";
echo "        }\n";
echo "        .picture-box {\n";
echo "            width: 180px;\n";
echo "            height: 220px;\n";
echo "            border: 2px solid #7fbf7f;\n";
echo "            display: flex;\n";
echo "            align-items: center;\n";
echo "            justify-content: center;\n";
echo "        }\n";
echo "        .picture-box img {\n";
echo "            max-width: 100%;\n";
echo "            max-height: 100%;\n";
echo "        }\n";
echo "    </style>\n";
echo "</head>\n";
echo "<body>\n";
echo "<div class=\"page\">\n";
echo "    <div class=\"header\">\n";
echo "        <h1>Grade Ranking</h1>\n";
echo "    </div>\n";
echo "    <form method=\"post\">\n";
echo "        <div class=\"form-row\">\n";
echo "            <input type=\"text\" name=\"name\" value=\"" . htmlspecialchars($name) . "\" placeholder=\"Enter Name\" required>\n";
echo "            <input type=\"number\" name=\"grade\" value=\"" . ($grade !== null ? htmlspecialchars($grade) : '') . "\" placeholder=\"Enter Grade\" required>\n";
echo "            <button type=\"submit\">Check Rank</button>\n";
echo "        </div>\n";
echo "    </form>\n";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "    <div class=\"result\">\n";
    echo "        <div class=\"result-left\">\n";
    echo "            <div class=\"name-box\">Name: " . htmlspecialchars($name ?: 'First Name MI Lastname') . "</div>\n";
    echo "            <div class=\"score-box\">Rank:<br>" . htmlspecialchars($rank) . "</div>\n";
    echo "            <div class=\"score-box\">Grade:<br>" . htmlspecialchars($grade) . "</div>\n";
    echo "        </div>\n";
    echo "        <div class=\"picture-box\">\n";
    echo "            <img src=\"" . htmlspecialchars($imageUrl) . "\" alt=\"Grade Image\">\n";
    echo "        </div>\n";
    echo "    </div>\n";
}

echo "</div>\n";
echo "</body>\n";
echo "</html>\n";

?>