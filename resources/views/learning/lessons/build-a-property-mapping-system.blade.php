<?php
// Topic 16.9: Build a Property Mapping System
$topic_16_9 = <<<'HTML'
<p>A property mapping system links parcel geometry with ownership, tax and address tables in one database.</p>

<h3>Learning goals</h3>
<ul>
    <li>Design parcel and owner tables</li>
    <li>Link them with keys</li>
    <li>Query properties by location or owner</li>
</ul>

<h3>Visual Guide: A parcel linked to its record</h3>
<img src="/images/Gemini_Generated_Image_90ce653f37c067a7.png" alt="A parcel linked to its record">

<h3>Building the property system</h3>
<ol>
    <li>Create a parcel polygon layer with a unique <code>parcel_id</code> field.</li>
    <li>Create a land record table with <code>parcel_id</code>, owner, survey number, area, use and date.</li>
    <li>Join the table to the parcel layer using <code>parcel_id</code>.</li>
    <li>Store both geometry and attributes in PostGIS so one database serves QGIS and web apps.</li>
    <li>Search records by clicking a parcel or filtering by owner or survey number.</li>
    <li>Keep owner and tax details in separate linked tables when a parcel has many records.</li>
</ol>

<h3>Tables and keys</h3>
<p>Keep geometry and property records linked by a shared key.</p>
<ul>
    <li><strong>Parcel table:</strong> Stores <code>parcel_id</code>, geometry, area and land use.</li>
    <li><strong>Land record table:</strong> Stores <code>parcel_id</code>, owner, survey number and validity date.</li>
    <li><strong>Relationship:</strong> One parcel links to its record; a foreign key keeps the link valid.</li>
</ul>

<h3>Searching and reporting</h3>
<ul>
    <li><strong>By map:</strong> Click a parcel to show its record card (Identify tool or web popup).</li>
    <li><strong>By attribute:</strong> Filter by <code>parcel_id</code>, owner name or survey number.</li>
    <li><strong>By location:</strong> Use <code>ST_Intersects</code> to find the parcel under a point.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Give every parcel a permanent parcel_id so the map and the land record always stay in sync.</p>
</div>
HTML;
echo $topic_16_9;
?>
