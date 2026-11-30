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
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Forward</div>
        <div style="padding:15px; font-size:14px;">Address (e.g., "1600 Pennsylvania Ave") &rarr; Coordinates (Lat/Lon).</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Reverse</div>
        <div style="padding:15px; font-size:14px;">Coordinates (Lat/Lon) &rarr; Address ("1600 Pennsylvania Ave").</div>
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