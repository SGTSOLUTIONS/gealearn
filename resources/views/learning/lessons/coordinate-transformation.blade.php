<p>
    Coordinate transformation is the process of converting spatial data from one Coordinate Reference System (CRS) to another. 
    This is essential when combining datasets from different sources, such as mixing a GPS dataset (WGS 84) with local cadastral data (a local projected CRS).
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand the difference between reprojection and datum transformation</li>
    <li>Use the correct EPSG codes</li>
    <li>Permanently transform data using QGIS export tools</li>
</ul>

<h3>Transformation concepts</h3>
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Reprojection</div>
        <div style="padding:15px; font-size:14px;">Mathematically converting coordinates from one projection to another (e.g., Lat/Lon to UTM).</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Datum Shift</div>
        <div style="padding:15px; font-size:14px;">Accounting for differences between earth models (e.g., WGS84 to NAD83). Tiny shifts, big impact on accuracy.</div>
    </div>
</div>

<h3>Common EPSG Codes</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">CRS</th>
            <th style="padding:10px; text-align:left;">EPSG Code</th>
            <th style="padding:10px; text-align:left;">Use Case</th>
        </tr>
        <tr><td style="padding:10px;">WGS 84</td><td style="padding:10px;">4326</td><td style="padding:10px;">Global GPS data, lat/lon</td></tr>
        <tr><td style="padding:10px;">Web Mercator</td><td style="padding:10px;">3857</td><td style="padding:10px;">Web maps (Google, OpenStreetMap)</td></tr>
        <tr><td style="padding:10px;">UTM Zone 44N</td><td style="padding:10px;">32644</td><td style="padding:10px;">Local mapping for specific regions (metres)</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> To permanently transform a layer in QGIS, right-click it, choose "Export > Save Features As", and pick a new CRS in the dialog.</p>
</div>