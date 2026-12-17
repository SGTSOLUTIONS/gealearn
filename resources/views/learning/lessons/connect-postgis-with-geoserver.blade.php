<?php
// Topic 16.11: Connect PostGIS with GeoServer
$topic_16_11 = <<<'HTML'
<p>GeoServer publishes PostGIS tables as standard web services such as WMS and WFS.</p>

<h3>Learning goals</h3>
<ul>
    <li>Add PostGIS as a data store</li>
    <li>Publish a layer</li>
    <li>Test WMS and WFS endpoints</li>
</ul>

<h3>Visual Guide: From database table to map service</h3>
<div style="display: flex; justify-content: center; align-items: center; margin: 20px 0;">
    <div style="width: 100%; max-width: 600px; display: flex; flex-direction: column; align-items: center; background: #eef4f0; padding: 15px; border-radius: 6px;">
        <div style="font-weight: bold; color: #005a70; margin-bottom: 10px;">From database table to map service</div>
        
        <svg viewBox="0 0 600 280" style="width: 100%;">
            <!-- PostGIS Cylinder -->
            <ellipse cx="60" cy="100" rx="30" ry="10" fill="#fdf0e0" stroke="#005a70" stroke-width="2" />
            <path d="M 30 100 L 30 200 C 30 210, 90 210, 90 200 L 90 100" fill="#fdf0e0" stroke="#005a70" stroke-width="2" />
            <text x="60" y="150" font-size="14" fill="#005a70" font-weight="bold" text-anchor="middle">PostGIS</text>
            <text x="60" y="240" font-size="11" fill="#666" text-anchor="middle">parcels table</text>

            <!-- Arrow -->
            <path d="M 100 150 L 150 150" stroke="#f07b24" stroke-width="2" />
            <polygon points="150,150 140,145 140,155" fill="#f07b24" />
            <text x="125" y="140" font-size="10" fill="#f07b24" font-weight="bold" text-anchor="middle">connect</text>

            <!-- GeoServer Box -->
            <rect x="160" y="40" width="200" height="220" fill="#f9f9f9" stroke="#005a70" stroke-width="2" rx="8" />
            <text x="260" y="65" font-size="14" fill="#005a70" font-weight="bold" text-anchor="middle">GeoServer</text>

            <rect x="180" y="80" width="160" height="40" fill="#fff" stroke="#005a70" stroke-width="2" rx="4" />
            <text x="260" y="100" font-size="12" fill="#005a70" font-weight="bold" text-anchor="middle">Workspace</text>
            <text x="260" y="114" font-size="10" fill="#666" text-anchor="middle">project name</text>

            <rect x="180" y="140" width="160" height="40" fill="#fff" stroke="#005a70" stroke-width="2" rx="4" />
            <text x="260" y="160" font-size="12" fill="#005a70" font-weight="bold" text-anchor="middle">Data store</text>
            <text x="260" y="174" font-size="10" fill="#666" text-anchor="middle">PostGIS connection</text>

            <rect x="180" y="200" width="160" height="40" fill="#fff" stroke="#005a70" stroke-width="2" rx="4" />
            <text x="260" y="220" font-size="12" fill="#005a70" font-weight="bold" text-anchor="middle">Layer</text>
            <text x="260" y="234" font-size="10" fill="#666" text-anchor="middle">published + styled</text>

            <!-- Arrows to WMS/WFS -->
            <path d="M 360 150 L 410 100" stroke="#f07b24" stroke-width="2" />
            <polygon points="410,100 400,105 405,112" fill="#f07b24" />

            <path d="M 360 170 L 410 200" stroke="#f07b24" stroke-width="2" />
            <polygon points="410,200 400,195 405,188" fill="#f07b24" />

            <!-- WMS/WFS Boxes -->
            <rect x="420" y="70" width="140" height="50" fill="#fff" stroke="#005a70" stroke-width="2" rx="4" />
            <text x="490" y="95" font-size="14" fill="#005a70" font-weight="bold" text-anchor="middle">WMS</text>
            <text x="490" y="110" font-size="10" fill="#666" text-anchor="middle">map images</text>

            <rect x="420" y="160" width="140" height="50" fill="#fff" stroke="#005a70" stroke-width="2" rx="4" />
            <text x="490" y="185" font-size="14" fill="#005a70" font-weight="bold" text-anchor="middle">WFS</text>
            <text x="490" y="200" font-size="10" fill="#666" text-anchor="middle">features</text>
        </svg>
        <div style="text-align: center; font-size: 11px; color: #d9534f; margin-top: 10px;">connect · publish · serve</div>
    </div>
</div>

<h3>Connecting GeoServer to PostGIS</h3>
<ol>
    <li>Open GeoServer and log in to the web admin interface.</li>
    <li>Go to Stores &gt; Add new Store &gt; PostGIS and enter the host, database, user and password.</li>
    <li>Save the data store and test the connection.</li>
    <li>Go to Layers &gt; Add a new resource, choose the store and select your spatial table.</li>
    <li>Set the native and declared CRS, then publish the layer.</li>
    <li>Test WMS GetMap and WFS GetFeature in a browser or QGIS.</li>
</ol>

<h3>Services and settings</h3>
<p>Publishing exposes your table through standard OGC services.</p>
<ul>
    <li><strong>WMS:</strong> Returns map images for display.</li>
    <li><strong>WFS:</strong> Returns vector features for querying and editing.</li>
    <li><strong>CRS:</strong> Set the correct native and declared CRS so clients align the layer properly.</li>
</ul>

<h3>Checks after publishing</h3>
<ul>
    <li><strong>Layer preview:</strong> Use GeoServer's Layer Preview to confirm the style and extent.</li>
    <li><strong>Performance:</strong> Ensure the geometry column has a spatial index in PostGIS.</li>
    <li><strong>Access:</strong> Use workspaces and security rules to control who can read or edit layers.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Test the WMS and WFS URLs in QGIS before wiring them into a web map.</p>
</div>
HTML;
echo $topic_16_11;
?>