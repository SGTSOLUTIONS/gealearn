<?php
// Topic 16.3: Convert CSV to Spatial Data
$topic_16_3 = <<<'HTML'
<p>A CSV file with longitude and latitude columns can be turned into a point layer.</p>

<h3>Learning goals</h3>
<ul>
    <li>Prepare a CSV for mapping</li>
    <li>Create points from X and Y</li>
    <li>Save the points as a layer</li>
</ul>

<h3>Visual Guide: CSV table to point layer</h3>
<div style="display: flex; justify-content: center; align-items: center; margin: 20px 0;">
    <div style="width: 100%; max-width: 600px; display: flex; flex-direction: column; align-items: center; background: #eef4f0; padding: 15px; border-radius: 6px;">
        <div style="font-weight: bold; color: #005a70; margin-bottom: 10px;">CSV table to point layer</div>
        
        <svg viewBox="0 0 600 300" style="width: 100%;">
            <!-- CSV Table -->
            <rect x="20" y="20" width="220" height="150" fill="#fff" stroke="#005a70" stroke-width="2" />
            <rect x="20" y="20" width="220" height="25" fill="#005a70" />
            <text x="45" y="37" font-size="11" fill="#fff" font-weight="bold" text-anchor="middle">name</text>
            <text x="115" y="37" font-size="11" fill="#fff" font-weight="bold" text-anchor="middle">lon</text>
            <text x="185" y="37" font-size="11" fill="#fff" font-weight="bold" text-anchor="middle">lat</text>
            
            <text x="45" y="65" font-size="10" fill="#333" text-anchor="middle">School A</text>
            <text x="115" y="65" font-size="10" fill="#333" text-anchor="middle">80.21</text>
            <text x="185" y="65" font-size="10" fill="#333" text-anchor="middle">13.05</text>
            <line x1="20" y1="75" x2="240" y2="75" stroke="#eee" />
            
            <text x="45" y="90" font-size="10" fill="#333" text-anchor="middle">School B</text>
            <text x="115" y="90" font-size="10" fill="#333" text-anchor="middle">80.24</text>
            <text x="185" y="90" font-size="10" fill="#333" text-anchor="middle">13.09</text>
            <line x1="20" y1="100" x2="240" y2="100" stroke="#eee" />
            
            <text x="45" y="115" font-size="10" fill="#333" text-anchor="middle">Clinic C</text>
            <text x="115" y="115" font-size="10" fill="#333" text-anchor="middle">80.19</text>
            <text x="185" y="115" font-size="10" fill="#333" text-anchor="middle">13.11</text>
            <line x1="20" y1="125" x2="240" y2="125" stroke="#eee" />
            
            <text x="45" y="140" font-size="10" fill="#333" text-anchor="middle">Market D</text>
            <text x="115" y="140" font-size="10" fill="#333" text-anchor="middle">80.27</text>
            <text x="185" y="140" font-size="10" fill="#333" text-anchor="middle">13.03</text>

            <text x="130" y="190" font-size="12" fill="#666" font-weight="bold" text-anchor="middle">places.csv</text>
            <text x="130" y="210" font-size="11" fill="#d9534f" text-anchor="middle">X = longitude, Y = latitude</text>

            <!-- Arrow -->
            <path d="M 260 100 L 310 100" stroke="#f07b24" stroke-width="3" />
            <polygon points="310,100 300,95 300,105" fill="#f07b24" />

            <!-- Point Map -->
            <rect x="320" y="20" width="260" height="220" fill="#fdf8f4" stroke="#ccc" stroke-width="1" />
            
            <!-- Roads -->
            <line x1="320" y1="80" x2="580" y2="100" stroke="#fff" stroke-width="4" />
            <line x1="380" y1="20" x2="400" y2="240" stroke="#fff" stroke-width="4" />
            
            <!-- Points -->
            <!-- Point A -->
            <path d="M 350 80 C 340 80, 340 95, 350 100 C 360 95, 360 80, 350 80 Z" fill="#d9534f" />
            <circle cx="350" cy="85" r="2" fill="#fff" />
            <text x="365" y="90" font-size="14" fill="#005a70" font-weight="bold">A</text>

            <!-- Point B -->
            <path d="M 450 60 C 440 60, 440 75, 450 80 C 460 75, 460 60, 450 60 Z" fill="#d9534f" />
            <circle cx="450" cy="65" r="2" fill="#fff" />
            <text x="465" y="70" font-size="14" fill="#005a70" font-weight="bold">B</text>

            <!-- Point C -->
            <path d="M 390 110 C 380 110, 380 125, 390 130 C 400 125, 400 110, 390 110 Z" fill="#d9534f" />
            <circle cx="390" cy="115" r="2" fill="#fff" />
            <text x="405" y="120" font-size="14" fill="#005a70" font-weight="bold">C</text>

            <!-- Point D -->
            <path d="M 520 160 C 510 160, 510 175, 520 180 C 530 175, 530 160, 520 160 Z" fill="#d9534f" />
            <circle cx="520" cy="165" r="2" fill="#fff" />
            <text x="535" y="170" font-size="14" fill="#005a70" font-weight="bold">D</text>

            <text x="450" y="260" font-size="12" fill="#005a70" font-weight="bold" text-anchor="middle">point layer, EPSG:4326</text>
        </svg>
    </div>
</div>

<h3>Turning a table into points</h3>
<ol>
    <li>Prepare the CSV with a header row and numeric longitude and latitude columns (dots as decimals).</li>
    <li>Open Layer &gt; Add Layer &gt; Add Delimited Text Layer.</li>
    <li>Choose CSV as the file format and select Point coordinates.</li>
    <li>Set X field = longitude, Y field = latitude and Geometry CRS = EPSG:4326.</li>
    <li>Click Add: the points appear on the map.</li>
    <li>Make it permanent with right-click &gt; Export &gt; Save Features As (GeoPackage or shapefile).</li>
</ol>

<h3>What the CSV needs</h3>
<p>The file is a plain table, so a few columns decide how it becomes a map.</p>
<ul>
    <li>Header row: Gives each column a clear name.</li>
    <li>X field: Longitude, in decimal degrees.</li>
    <li>Y field: Latitude, in decimal degrees.</li>
    <li>Geometry CRS: EPSG:4326 for GPS coordinates.</li>
</ul>

<h3>Why points land in the wrong place</h3>
<p>Most CSV problems come from the order or the format of the numbers.</p>
<ul>
    <li>Use dots as decimals and keep the columns numeric, with no text or units.</li>
    <li>Points in the wrong ocean usually mean X and Y are swapped.</li>
</ul>

<h3>Saving and extending the table</h3>
<ul>
    <li><strong>Temporary layer:</strong> A delimited text layer is only a view of the file. Export it to GeoPackage or shapefile to keep the points.</li>
    <li><strong>Other coordinate columns:</strong> If the CSV holds projected coordinates, choose that CRS instead of EPSG:4326. Check the units before you load.</li>
    <li><strong>Next steps:</strong> Once the points exist, they can be joined to wards or buffered. This is how survey lists become analysis.</li>
</ul>

<div class="tip" style="background:#fff3e0; border-left:4px solid #FF9800; padding:10px; margin:15px 0; border-radius:4px;">
    <p style="margin:0"><strong>Practical tip:</strong> Points in the wrong ocean usually mean X and Y are swapped.</p>
</div>
HTML;
echo $topic_16_3;
?>