<p>
    Geocoding is the process of turning a text address into a spatial coordinate (latitude and longitude). 
    Reverse geocoding does the exact opposite: it takes a coordinate and returns the nearest street address or place name.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Geocode a table of addresses into points</li>
    <li>Reverse geocode points back into readable text</li>
    <li>Understand the limitations and accuracy issues of geocoding</li>
</ul>

<h3>Geocoding concepts</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Forward</div>
        <div class="gx-body">Address (e.g., "1600 Pennsylvania Ave") &rarr; Coordinates (Lat/Lon).</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Reverse</div>
        <div class="gx-body">Coordinates (Lat/Lon) &rarr; Address ("1600 Pennsylvania Ave").</div>
    </div>
</div>

<h3>Common tools</h3>
<ul>
    <li><strong>Nominatim:</strong> Free, open-source geocoder (built into QGIS). Good for general use.</li>
    <li><strong>Google Maps / ArcGIS:</strong> Commercial APIs that provide highly accurate data, but require an API key and payment.</li>
    <li><strong>Local Address Databases:</strong> The most accurate option for specific cities or countries.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Geocoding accuracy is never 100%. Always check the output visually to ensure points didn't land in the wrong city or ocean.</p>
</div>