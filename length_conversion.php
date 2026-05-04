<!DOCTYPE html>
<html>
<head>
<title>Measure Conversion Chart</title>
<style>

        body {

            font-family: Arial;

            background-color: #f4f4f4;

        }

        .page {

            width: 850px;

            margin: 30px auto;

            background-color: white;

            padding: 30px;

            border-top: 5px solid black;

        }

        .top {

            display: flex;

            justify-content: space-between;

            margin-bottom: 25px;

            font-size: 14px;

        }

        h1 {

            color: #3b5f91;

            font-size: 28px;

            letter-spacing: 1px;

        }

        table {

            width: 100%;

            border-collapse: collapse;

            margin-bottom: 25px;

            font-size: 16px;

        }

        th {

            background-color: yellow;

            color: black;

            padding: 5px;

            border: 1px solid gray;

            font-size: 18px;

        }

        td {

            border: 1px solid gray;

            padding: 6px;

        }

        .equal {

            text-align: center;

            width: 30px;

        }

        .short {

            width: 100px;

        }
</style>
</head>
<body>
<div class="page">
<?php

        $name = "PAUL TERENCE GUADALUPE";

        $date = date("F d, Y");

        $cm_mm = 1 * 10;

        $dm_cm = 1 * 10;

        $m_cm = 1 * 100;

        $km_m = 1 * 1000;

        $ft_in = 1 * 12;

        $yd_ft = 1 * 3;

        $chain_yd = 1 * 22;

        $furlong_yd = 1 * 220;

        $mile_yd = 1 * 1760;

        $mm_in = 1 * 0.03937;

        $cm_in = 1 * 0.39370;

        $m_in = 1 * 39.37008;

        $m_ft = 1 * 3.28084;

        $m_yd = 1 * 1.09361;

        $km_yd = 1 * 1093.6133;

        $km_mi = 1 * 0.62137;

        $in_cm = 1 * 2.54;

        $ft_cm = 1 * 30.48;

        $yd_cm = 1 * 91.44;

        $yd_m = 1 * 0.9144;

        $mi_m = 1 * 1609.344;

        $mi_km = 1 * 1.609344;

    ?>
<div class="top">
<p>Name: <?php echo $name; ?></p>
<p>Date: <?php echo $date; ?></p>
</div>
<h1>MEASURE CONVERSION CHART - LENGTHS (UK)</h1>
<table>
<tr>
<th colspan="6">METRIC CONVERSIONS</th>
</tr>
<tr>
<td>1 centimetre</td>
<td class="equal">=</td>
<td><?php echo $cm_mm; ?> millimetres</td>
<td class="short">1 cm</td>
<td class="equal">=</td>
<td>10 mm</td>
</tr>
<tr>
<td>1 decimetre</td>
<td class="equal">=</td>
<td><?php echo $dm_cm; ?> centimetres</td>
<td>1 dm</td>
<td class="equal">=</td>
<td>10 cm</td>
</tr>
<tr>
<td>1 metre</td>
<td class="equal">=</td>
<td><?php echo $m_cm; ?> centimetres</td>
<td>1 m</td>
<td class="equal">=</td>
<td>100 cm</td>
</tr>
<tr>
<td>1 kilometre</td>
<td class="equal">=</td>
<td><?php echo $km_m; ?> metres</td>
<td>1 km</td>
<td class="equal">=</td>
<td>1000 m</td>
</tr>
</table>
<table>
<tr>
<th colspan="6">IMPERIAL CONVERSIONS</th>
</tr>
<tr>
<td>1 foot</td>
<td class="equal">=</td>
<td><?php echo $ft_in; ?> inches</td>
<td class="short">1 ft</td>
<td class="equal">=</td>
<td>12 in</td>
</tr>
<tr>
<td>1 yard</td>
<td class="equal">=</td>
<td><?php echo $yd_ft; ?> feet</td>
<td>1 yd</td>
<td class="equal">=</td>
<td>3 ft</td>
</tr>
<tr>
<td>1 chain</td>
<td class="equal">=</td>
<td><?php echo $chain_yd; ?> yards</td>
<td>1 ch</td>
<td class="equal">=</td>
<td>22 yd</td>
</tr>
<tr>
<td>1 furlong</td>
<td class="equal">=</td>
<td><?php echo $furlong_yd; ?> yards</td>
<td>1 fur</td>
<td class="equal">=</td>
<td>220 yd</td>
</tr>
<tr>
<td>1 mile</td>
<td class="equal">=</td>
<td><?php echo $mile_yd; ?> yards</td>
<td>1 mi</td>
<td class="equal">=</td>
<td>1760 yd</td>
</tr>
</table>
<table>
<tr>
<th colspan="6">METRIC -> IMPERIAL CONVERSIONS</th>
</tr>
<tr>
<td>1 millimetre</td>
<td class="equal">=</td>
<td><?php echo $mm_in; ?> inches</td>
<td class="short">1 mm</td>
<td class="equal">=</td>
<td>0.03937 in</td>
</tr>
<tr>
<td>1 centimetre</td>
<td class="equal">=</td>
<td><?php echo $cm_in; ?> inches</td>
<td>1 cm</td>
<td class="equal">=</td>
<td>0.39370 in</td>
</tr>
<tr>
<td>1 metre</td>
<td class="equal">=</td>
<td><?php echo $m_in; ?> inches</td>
<td>1 m</td>
<td class="equal">=</td>
<td>39.37008 in</td>
</tr>
<tr>
<td>1 metre</td>
<td class="equal">=</td>
<td><?php echo $m_ft; ?> feet</td>
<td>1 m</td>
<td class="equal">=</td>
<td>3.28084 ft</td>
</tr>
<tr>
<td>1 metre</td>
<td class="equal">=</td>
<td><?php echo $m_yd; ?> yards</td>
<td>1 m</td>
<td class="equal">=</td>
<td>1.09361 yd</td>
</tr>
<tr>
<td>1 kilometre</td>
<td class="equal">=</td>
<td><?php echo $km_yd; ?> yards</td>
<td>1 km</td>
<td class="equal">=</td>
<td>1093.6133 yd</td>
</tr>
<tr>
<td>1 kilometre</td>
<td class="equal">=</td>
<td><?php echo $km_mi; ?> miles</td>
<td>1 km</td>
<td class="equal">=</td>
<td>0.62137 mi</td>
</tr>
</table>
<table>
<tr>
<th colspan="6">IMPERIAL -> METRIC CONVERSIONS</th>
</tr>
<tr>
<td>1 inch</td>
<td class="equal">=</td>
<td><?php echo $in_cm; ?> centimetres</td>
<td class="short">1 in</td>
<td class="equal">=</td>
<td>2.54 cm</td>
</tr>
<tr>
<td>1 foot</td>
<td class="equal">=</td>
<td><?php echo $ft_cm; ?> centimetres</td>
<td>1 ft</td>
<td class="equal">=</td>
<td>30.48 cm</td>
</tr>
<tr>
<td>1 yard</td>
<td class="equal">=</td>
<td><?php echo $yd_cm; ?> centimetres</td>
<td>1 yd</td>
<td class="equal">=</td>
<td>91.44 cm</td>
</tr>
<tr>
<td>1 yard</td>
<td class="equal">=</td>
<td><?php echo $yd_m; ?> metres</td>
<td>1 yd</td>
<td class="equal">=</td>
<td>0.9144 m</td>
</tr>
<tr>
<td>1 mile</td>
<td class="equal">=</td>
<td><?php echo $mi_m; ?> metres</td>
<td>1 mi</td>
<td class="equal">=</td>
<td>1609.344 m</td>
</tr>
<tr>
<td>1 mile</td>
<td class="equal">=</td>
<td><?php echo $mi_km; ?> kilometres</td>
<td>1 mi</td>
<td class="equal">=</td>
<td>1.609344 km</td>
</tr>
</table>
</div>
</body>
</html>