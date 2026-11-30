<p>
    A spatial join copies attributes from one layer to another based on location, not on a shared ID.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Join attributes by location</li>
    <li>Choose one-to-one or one-to-many</li>
    <li>Use a field join when an ID exists</li>
    <li>Count features per polygon</li>
</ul>

<h3>Example result: schools with ward names</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">id</th>
            <th style="padding:10px; text-align:left;">school</th>
            <th style="padding:10px; text-align:left;">ward</th>
        </tr>
        <tr><td style="padding:10px;">S1</td><td style="padding:10px;">School 1</td><td style="padding:10px;">Ward A</td></tr>
        <tr><td style="padding:10px;">S2</td><td style="padding:10px;">School 2</td><td style="padding:10px;">Ward B</td></tr>
        <tr><td style="padding:10px;">S3</td><td style="padding:10px;">School 3</td><td style="padding:10px;">Ward C</td></tr>
        <tr><td style="padding:10px;">S4</td><td style="padding:10px;">School 4</td><td style="padding:10px;">Ward E</td></tr>
    </table>
</div>

<h3>Join settings</h3>
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Tool</div>
        <div style="padding:15px; font-size:14px;">Vector &gt; Data Management Tools &gt; Join Attributes by Location.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">One-to-one</div>
        <div style="padding:15px; font-size:14px;">Takes the first match.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">One-to-many</div>
        <div style="padding:15px; font-size:14px;">Makes a row per match.</div>
    </div>
</div>

<h3>Related tools</h3>
<ul>
    <li>A shared ID exists: use Join Attributes by Field Value instead.</li>
    <li>Counts per polygon: use Join by Location (Summary) or Count Points in Polygon.</li>
    <li>The ward is copied from the polygon each point falls in.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Need counts per polygon (schools per ward)? Use Join by Location (Summary) or Count Points in Polygon.</p>
</div>