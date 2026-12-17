<?php
// Topic 16.2: Import and Display Shapefiles
$topic_16_2 = <<<'HTML'
<p>A shapefile is a set of files that together hold one layer. Load it, check it and read its attributes while keeping all companion files in the same folder.</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the files of a shapefile</li>
    <li>Load and zoom to a layer</li>
    <li>Check the CRS and attributes</li>
</ul>

<h2>Visual Guide: One shapefile = four files</h2>
<div style="display: flex; justify-content: center; align-items: center; margin: 20px 0;">
    <div style="width: 100%; max-width: 600px; display: flex; flex-direction: column; align-items: center; background: #eef4f0; padding: 15px; border-radius: 6px;">
        <div style="font-weight: bold; color: #005a70; margin-bottom: 10px;">One shapefile = four files</div>
        
        <svg viewBox="0 0 600 300" style="width: 100%;">
            <!-- File Boxes -->
            <rect x="20" y="40" width="140" height="40" fill="#f4b4b4" stroke="#d9534f" stroke-width="2" rx="4" />
            <text x="90" y="65" font-size="14" fill="#333" font-weight="bold" text-anchor="middle">.shp</text>
            <text x="180" y="65" font-size="13" fill="#666">shapes</text>

            <rect x="20" y="90" width="140" height="40" fill="#d5f4d5" stroke="#2ecc71" stroke-width="2" rx="4" />
            <text x="90" y="115" font-size="14" fill="#333" font-weight="bold" text-anchor="middle">.shx</text>
            <text x="180" y="115" font-size="13" fill="#666">index</text>

            <rect x="20" y="140" width="140" height="40" fill="#e3f2fd" stroke="#2980b9" stroke-width="2" rx="4" />
            <text x="90" y="165" font-size="14" fill="#333" font-weight="bold" text-anchor="middle">.dbf</text>
            <text x="180" y="165" font-size="13" fill="#666">attributes</text>

            <rect x="20" y="190" width="140" height="40" fill="#fdf0e0" stroke="#f07b24" stroke-width="2" rx="4" />
            <text x="90" y="215" font-size="14" fill="#333" font-weight="bold" text-anchor="middle">.prj</text>
            <text x="180" y="215" font-size="13" fill="#666">CRS</text>

            <!-- Bracket -->
            <line x1="170" y1="40" x2="170" y2="230" stroke="#666" stroke-width="2" />
            <line x1="170" y1="40" x2="180" y2="40" stroke="#666" stroke-width="2" />
            <line x1="170" y1="230" x2="180" y2="230" stroke="#666" stroke-width="2" />

            <!-- Arrow -->
            <path d="M 210 135 L 250 135" stroke="#f07b24" stroke-width="3" />
            <polygon points="250,135 240,130 240,140" fill="#f07b24" />
            <text x="230" y="125" font-size="11" fill="#f07b24" font-weight="bold" text-anchor="middle">one</text>
            <text x="230" y="155" font-size="11" fill="#f07b24" font-weight="bold" text-anchor="middle">layer</text>

            <!-- Map Grid -->
            <rect x="270" y="20" width="300" height="240" fill="#fdf8f4" stroke="#ccc" stroke-width="1" />
            
            <rect x="290" y="40" width="70" height="60" fill="#e3f2fd" stroke="#005a70" stroke-width="1" />
            <rect x="370" y="40" width="70" height="60" fill="#e3f2fd" stroke="#005a70" stroke-width="1" />
            <rect x="450" y="40" width="70" height="60" fill="#e3f2fd" stroke="#005a70" stroke-width="1" />

            <rect x="290" y="110" width="70" height="60" fill="#d5f4d5" stroke="#005a70" stroke-width="1" />
            <rect x="370" y="110" width="70" height="60" fill="#fdf0e0" stroke="#f07b24" stroke-width="3" />
            <text x="405" y="145" font-size="11" fill="#f07b24" font-weight="bold" text-anchor="middle">selected</text>
            <rect x="450" y="110" width="70" height="60" fill="#d5f4d5" stroke="#005a70" stroke-width="1" />

            <rect x="290" y="180" width="70" height="60" fill="#fdf0e0" stroke="#005a70" stroke-width="1" />
            <rect x="370" y="180" width="70" height="60" fill="#fdf0e0" stroke="#005a70" stroke-width="1" />
            <rect x="450" y="180" width="70" height="60" fill="#fdf0e0" stroke="#005a70" stroke-width="1" />
        </svg>
        <div style="text-align: center; font-size: 11px; color: #d9534f; margin-top: 10px;">keep the parts together</div>
    </div>
</div>

<h3>Loading a shapefile</h3>
<ol>
    <li>Keep all parts together in one folder: .shp, .shx, .dbf and .prj.</li>
    <li>Open Layer &gt; Add Layer &gt; Add Vector Layer and choose the .shp file, or drag it onto the canvas.</li>
    <li>Right-click the layer and choose Zoom to Layer(s) to see the whole dataset.</li>
    <li>Check the CRS with right-click &gt; Layer CRS; it comes from the .prj file.</li>
    <li>Open the attribute table (F6) and check the fields and a few rows.</li>
    <li>Use the Identify tool (Ctrl+Shift+I) to click a feature and read its values.</li>
</ol>

<h3>The files of a shapefile</h3>
<p>One shapefile is really a group of files that must stay together.</p>
<ul>
    <li><strong>.shp:</strong> Holds the shapes.</li>
    <li><strong>.shx:</strong> The index that links shapes to rows.</li>
    <li><strong>.dbf:</strong> The attribute table.</li>
    <li><strong>.prj:</strong> The coordinate reference system.</li>
</ul>

<h3>Fixing a layer in the wrong place</h3>
<p>A layer that lands far away is almost always a coordinate system problem.</p>
<ul>
    <li>The CRS comes from the .prj file, so check that it is present and correct.</li>
    <li>Assign the correct CRS to the layer first, and reproject it only afterwards.</li>
</ul>

<h3>Formats, field names and alternatives</h3>
<ul>
    <li><strong>Shapefile limits:</strong> Field names are cut to 10 characters and one file holds one geometry type. GeoPackage avoids these limits.</li>
    <li><strong>Zoom to Layer:</strong> It fits the map window to the whole dataset. It is the quickest way to see whether the data loaded at all.</li>
    <li><strong>Identify tool:</strong> It shows the values of the feature you click. Use it to confirm that the map and the table agree.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> If the layer lands in the wrong place, the .prj file is probably missing or wrong.</p>
</div>
HTML;
echo $topic_16_2;
?>