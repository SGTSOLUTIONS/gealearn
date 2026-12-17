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
<div style="display: flex; justify-content: center; align-items: center; margin: 20px 0;">
    <div style="width: 100%; max-width: 600px; display: flex; flex-direction: column; align-items: center; background: #eef4f0; padding: 15px; border-radius: 6px;">
        <div style="font-weight: bold; color: #005a70; margin-bottom: 10px;">A parcel linked to its record</div>
        
        <svg viewBox="0 0 600 250" style="width: 100%;">
            <!-- Parcel Polygon -->
            <polygon points="50,50 220,30 240,200 70,220" fill="#fdf0e0" stroke="#005a70" stroke-width="3" />
            <text x="145" y="125" font-size="18" fill="#005a70" font-weight="bold" text-anchor="middle">P101</text>
            
            <!-- Link Line -->
            <line x1="240" y1="125" x2="290" y2="125" stroke="#f07b24" stroke-width="3" stroke-dasharray="6,4" />
            <circle cx="290" cy="125" r="5" fill="#f07b24" />
            <text x="260" y="115" font-size="12" fill="#f07b24" text-anchor="middle">parcel_id</text>

            <!-- Record Table -->
            <rect x="310" y="40" width="260" height="170" fill="#fff" stroke="#005a70" stroke-width="2" rx="4" />
            <rect x="310" y="40" width="260" height="25" fill="#005a70" rx="4" />
            <text x="440" y="57" font-size="12" fill="#fff" font-weight="bold" text-anchor="middle">LAND RECORD</text>

            <text x="325" y="85" font-size="11" fill="#333" font-weight="bold">Parcel</text>
            <text x="450" y="85" font-size="11" fill="#333">P101</text>

            <text x="325" y="105" font-size="11" fill="#333" font-weight="bold">Owner</text>
            <text x="450" y="105" font-size="11" fill="#333">R. Kumar</text>

            <text x="325" y="125" font-size="11" fill="#333" font-weight="bold">Survey no</text>
            <text x="450" y="125" font-size="11" fill="#333">45/2</text>

            <text x="325" y="145" font-size="11" fill="#333" font-weight="bold">Area</text>
            <text x="450" y="145" font-size="11" fill="#333">450 m&sup2;</text>

            <text x="325" y="165" font-size="11" fill="#333" font-weight="bold">Use</text>
            <text x="450" y="165" font-size="11" fill="#333">Residential</text>

            <text x="325" y="185" font-size="11" fill="#333" font-weight="bold">Valid from</text>
            <text x="450" y="185" font-size="11" fill="#333">2024-01-10</text>
        </svg>
    </div>
</div>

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