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
<div style="background:#eef5fc; border:1px solid #cfe2f3; border-radius:6px; padding:16px; text-align:center; margin:15px 0;">
    <div style="font-weight:bold; font-size:12px; color:#1b4f5c; margin-bottom:10px;">Area, perimeter and units</div>
    <svg viewBox="0 0 360 140" width="100%" style="max-width:420px;">
        <polygon points="90,95 60,60 110,35 200,25 265,65 210,110 105,115" fill="#ffe599" stroke="#d95f02" stroke-width="3" />
        <circle cx="90" cy="95" r="4" fill="#1b4f5c" />
        <circle cx="60" cy="60" r="4" fill="#1b4f5c" />
        <circle cx="110" cy="35" r="4" fill="#1b4f5c" />
        <circle cx="200" cy="25" r="4" fill="#1b4f5c" />
        <circle cx="265" cy="65" r="4" fill="#1b4f5c" />
        <circle cx="210" cy="110" r="4" fill="#1b4f5c" />
        <circle cx="105" cy="115" r="4" fill="#1b4f5c" />
        <text x="55" y="30" font-size="10" fill="#d95f02" font-style="italic">perimeter = outline</text>
        <text x="115" y="60" font-size="10" fill="#555" font-style="italic">area = inside</text>
        <text x="130" y="82" font-size="13" fill="#1b4f5c" font-weight="bold">A = 450 m2</text>
        <text x="270" y="48" font-size="11" fill="#d95f02" font-weight="bold">26.1 m</text>
        <text x="120" y="132" font-size="11" fill="#d95f02" font-weight="bold">28.4 m</text>
    </svg>
    <div style="display:inline-block; background:#fff; border:2px solid #1b4f5c; border-radius:6px; padding:6px 16px; font-size:11px; font-weight:bold; color:#1b4f5c; margin-top:6px;">
        m2 / 10,000 = hectares &nbsp;&nbsp; m2 / 4,046.86 = acres
    </div>
    <div style="font-size:11px; color:#d9534f; margin-top:10px;">state the unit on every report</div>
</div>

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