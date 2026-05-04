<?php

echo "<!DOCTYPE html>\n";
echo "<html>\n";
echo "<head>\n";
echo "    <title>Two-Digit Combinations</title>\n";
echo "    <style>\n";
echo "        body {\n";
echo "            font-family: Arial;\n";
echo "            background-color: #f9f9f9;\n";
echo "        }\n";
echo "        .container {\n";
echo "            max-width: 900px;\n";
echo "            margin: 50px auto;\n";
echo "            padding: 20px;\n";
echo "            background: white;\n";
echo "            border: 2px solid #7fbf7f;\n";
echo "        }\n";
echo "        h2 {\n";
echo "            text-align: center;\n";
echo "        }\n";
echo "        .output {\n";
echo "            font-family: monospace;\n";
echo "            white-space: pre-wrap;\n";
echo "        }\n";
echo "    </style>\n";
echo "</head>\n";
echo "<body>\n";
echo "\n";
echo "<div class=\"container\">\n";
echo "    <h2>Two-Digit Decimal Combinations</h2>\n";
echo "    <div class=\"output\">\n";

for ($i = 0; $i < 100; $i++) {
    printf("%02d", $i);
    if ($i < 99) {
        echo ", ";
    }
}

echo "\n    </div>\n";
echo "</div>\n";
echo "\n";
echo "</body>\n";
echo "</html>\n";

?>