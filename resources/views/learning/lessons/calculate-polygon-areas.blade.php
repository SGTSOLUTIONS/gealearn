<?php
// Topic 16.5: Calculate Polygon Areas
$topic_16_5 = <<<'HTML'
<p>The Field Calculator stores each polygon's area in a new field.</p>

<h3>Learning goals</h3>
<ul>
    <li>Set measurement units</li>
    <li>Add an area field</li>
    <li>Find the largest and smallest polygons</li>
</ul>

<h3>Visual Guide: Area, perimeter and units</h3>
<img src="/images/Gemini_Generated_Image_ad71fe541ec7a553.png" alt="Shapefiles visual guide" style="width: 100%; height: auto; display: block;">

<h3>Calculating areas</h3>
<ol>
    <li>Set Project &gt; Properties &gt; General &gt; Measurements: the ellipsoid and area units (square metres).</li>
    <li>Open the attribute table and click the Field Calculator (Ctrl+I).</li>
    <li>Create a new field named area_ha of type Decimal number.</li>
    <li>Enter the expression $area / 10000 to get hectares (with area units in square metres).</li>
    <li>Click OK and save the edits.</li>
    <li>Sort the column to find the largest and the smallest polygons.</li>
</ol>

<h3>Area units</h3>
<p>State the unit every time, because the same number can mean different things.</p>
<ul>
    <li><strong>Square metre:</strong> The base unit when area units are set to square metres.</li>
    <li><strong>Hectare:</strong> 10,000 square metres.</li>
    <li><strong>Acre:</strong> About 4,046.86 square metres.</li>
    <li><strong>Perimeter:</strong> The length of the outline.</li>
</ul>

<h3>Checking the settings first</h3>
<p>Wrong settings are the main reason for areas that look too big or too small.</p>
<ul>
    <li>The $area expression gives square metres only when the project area unit is set to square metres.</li>
    <li>Use a suitable projected CRS or an ellipsoid, so areas are not calculated in degrees.</li>
</ul>

<h3>Comparing and reporting</h3>
<ul>
    <li><strong>Recorded and calculated areas:</strong> Compare the new value with the area in the land record. Review any parcel that differs by more than your tolerance.</li>
    <li><strong>Perimeter:</strong> The same Field Calculator can store the outline length. Use it for fencing or boundary length estimates.</li>
    <li><strong>Reporting:</strong> Show the unit in the column name or the report title. This stops readers from mixing hectares and square metres.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Check the area units in the project settings before you divide by 10,000.</p>
</div>
HTML;
echo $topic_16_5;
?>
