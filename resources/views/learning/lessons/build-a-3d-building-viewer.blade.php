<?php
// Topic 16.13: Build a 3D Building Viewer
$topic_16_13 = <<<'HTML'
<p>A 3D viewer extrudes building footprints by their height to show a city in three dimensions.</p>

<h3>Learning goals</h3>
<ul>
    <li>Prepare a height field</li>
    <li>Export footprints as GeoJSON</li>
    <li>Extrude them in CesiumJS</li>
</ul>

<h3>Visual Guide: Extruding footprints into buildings</h3>
<div style="display: flex; justify-content: center; align-items: center; margin: 20px 0;">
    <div style="width: 100%; max-width: 650px; display: flex; flex-direction: column; align-items: center; background: #eef4f0; padding: 20px 10px; border-radius: 6px; font-family: sans-serif;">
        
        <div style="font-weight: bold; color: #005a70; margin-bottom: 15px; font-size: 14px;">Extruding footprints into buildings</div>
        
        <svg viewBox="0 0 650 320" style="width: 100%;">
            
            <!-- ================= LEFT SIDE: 2D FOOTPRINTS ================= -->
            <text x="110" y="70" font-size="13" fill="#666" font-weight="bold" text-anchor="middle">2D footprints</text>
            
            <!-- Footprint 1 -->
            <rect x="60" y="100" width="45" height="45" fill="#fdf0e0" stroke="#005a70" stroke-width="2" />
            <text x="82.5" y="127" font-size="12" fill="#333" font-weight="bold" text-anchor="middle">20 m</text>

            <!-- Footprint 2 -->
            <rect x="120" y="100" width="45" height="45" fill="#fdf0e0" stroke="#005a70" stroke-width="2" />
            <text x="142.5" y="127" font-size="12" fill="#333" font-weight="bold" text-anchor="middle">45 m</text>

            <!-- Footprint 3 -->
            <rect x="60" y="160" width="45" height="45" fill="#fdf0e0" stroke="#005a70" stroke-width="2" />
            <text x="82.5" y="187" font-size="12" fill="#333" font-weight="bold" text-anchor="middle">12 m</text>

            <!-- Footprint 4 -->
            <rect x="120" y="160" width="45" height="45" fill="#fdf0e0" stroke="#005a70" stroke-width="2" />
            <text x="142.5" y="187" font-size="12" fill="#333" font-weight="bold" text-anchor="middle">30 m</text>

            <!-- Arrow -->
            <path d="M 185 152 L 215 152" stroke="#f07b24" stroke-width="2" />
            <polygon points="215,152 205,147 205,157" fill="#f07b24" />
            <text x="200" y="142" font-size="11" fill="#f07b24" font-weight="bold" text-anchor="middle">+ height</text>

            <!-- ================= RIGHT SIDE: 3D BUILDINGS ================= -->
            
            <!-- Ground Plane -->
            <polygon points="260,210 380,270 540,210 420,150" fill="#e8f5e9" stroke="#2ecc71" stroke-width="1.5" opacity="0.6" />

            <!-- Building 1 (Back Left - 20m) -->
            <!-- Top -->
            <polygon points="340,150 380,130 420,150 380,170" fill="#e8a57a" stroke="#333" stroke-width="1" />
            <!-- Right Wall -->
            <polygon points="380,130 420,150 420,200 380,180" fill="#b87d56" stroke="#333" stroke-width="1" />
            <!-- Left Wall -->
            <polygon points="340,150 380,170 380,180 340,160" fill="#d1946b" stroke="#333" stroke-width="1" />

            <!-- Building 2 (Back Right - 58m) -->
            <!-- Top -->
            <polygon points="450,110 490,90 530,110 490,130" fill="#e8a57a" stroke="#333" stroke-width="1" />
            <!-- Right Wall -->
            <polygon points="490,90 530,110 530,230 490,210" fill="#b87d56" stroke="#333" stroke-width="1" />
            <!-- Left Wall -->
            <polygon points="450,110 490,130 490,210 450,190" fill="#d1946b" stroke="#333" stroke-width="1" />
            <text x="510" y="95" font-size="12" fill="#333" font-weight="bold">58 m</text>

            <!-- Building 3 (Front Left - 12m) -->
            <!-- Top -->
            <polygon points="300,220 340,200 380,220 340,240" fill="#e8a57a" stroke="#333" stroke-width="1" />
            <!-- Right Wall -->
            <polygon points="340,200 380,220 380,260 340,240" fill="#b87d56" stroke="#333" stroke-width="1" />
            <!-- Left Wall -->
            <polygon points="300,220 340,240 340,260 300,240" fill="#d1946b" stroke="#333" stroke-width="1" />

            <!-- Building 4 (Front Center - 45m) -->
            <!-- Top -->
            <polygon points="380,180 420,160 460,180 420,200" fill="#e8a57a" stroke="#333" stroke-width="1" />
            <!-- Right Wall -->
            <polygon points="420,160 460,180 460,230 420,210" fill="#b87d56" stroke="#333" stroke-width="1" />
            <!-- Left Wall -->
            <polygon points="380,180 420,200 420,210 380,190" fill="#d1946b" stroke="#333" stroke-width="1" />

            <!-- Bottom Text -->
            <text x="400" y="300" font-size="12" fill="#666" font-weight="bold" text-anchor="middle">extruded in CesiumJS</text>

        </svg>
        
        <div style="text-align: center; font-size: 12px; color: #d9534f; margin-top: 10px;">height turns 2D into 3D</div>
    </div>
</div>

<h3>Extruding buildings in 3D</h3>
<ol>
    <li>Prepare a footprint layer with a numeric height field (metres, or floors x 3).</li>
    <li>Check that geometries are valid and the CRS is EPSG:4326 for web use.</li>
    <li>Export the layer as GeoJSON.</li>
    <li>In CesiumJS, create a Viewer and load the GeoJSON as a data source.</li>
    <li>Set each polygon's extruded height from the height field and colour by use or height.</li>
    <li>Fly the camera to the data and tilt the view to check the result.</li>
</ol>

<h3>What a 3D viewer needs</h3>
<p>Flat shapes become buildings once they have a height.</p>
<ul>
    <li>Footprints: Building outlines as polygons.</li>
    <li>Height field: A number in metres for each building.</li>
    <li>GeoJSON: The format the viewer reads.</li>
    <li>Viewer: The CesiumJS globe that draws the buildings.</li>
</ul>

<h3>Fixing flat or missing buildings</h3>
<p>Most 3D problems trace back to the height data.</p>
<ul>
    <li>Colour the buildings by use or height to make the model easier to read.</li>
    <li>If floors are known but heights are not, about 3 metres per floor is a reasonable start.</li>
</ul>

<h3>Heights, tokens and performance</h3>
<ul>
    <li>Sources of height: Height can come from floor counts, drone surveys or LiDAR. Note which source you used.</li>
    <li>Order of work: Clean the footprint geometry and the height field first. Keep the token out of shared scripts.</li>
    <li>Performance: Thousands of buildings can slow the browser. Stream them as 3D Tiles for a large city.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Missing or zero heights give flat buildings: check the height field first.</p>
</div>
HTML;
echo $topic_16_13;
?>