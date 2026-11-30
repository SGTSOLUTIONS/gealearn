<p>
    GPS data collection uses satellite constellations to record precise locations in the field. 
    Modern smartphones and dedicated GPS devices allow you to collect spatial data (points, lines, and polygons) along with custom attributes while walking through a study area.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand GPS accuracy and the factors that degrade it</li>
    <li>Collect points, lines (tracks), and polygons (areas)</li>
    <li>Export GPS data for use in desktop GIS</li>
</ul>

<h3>GPS data types</h3>
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Waypoints</div>
        <div style="padding:15px; font-size:14px;">Single points with a specific coordinate (e.g., a water sample site).</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Tracks</div>
        <div style="padding:15px; font-size:14px;">Continuous lines recorded as you move (e.g., a hiking trail or road).</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">Areas</div>
        <div style="padding:15px; font-size:14px;">Polygons recorded by walking the perimeter of a field or building.</div>
    </div>
</div>

<h3>Improving GPS accuracy</h3>
<ul>
    <li><strong>Clear sky view:</strong> Trees, buildings, and canyons block satellite signals, causing "drift".</li>
    <li><strong>Wait time:</strong> Give the device 1-2 minutes to lock onto at least 4 satellites before saving a point.</li>
    <li><strong>Accuracy threshold:</strong> Most apps show estimated accuracy (e.g., ±3m). Reject points with high error margins.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Always carry a power bank. GPS antennas drain phone batteries very quickly in the field.</p>
</div>