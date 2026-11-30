<p>
    Proximity analysis measures how near features are to each other.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Find the nearest feature and its distance</li>
    <li>Create zones at several distances</li>
    <li>Measure distances between points</li>
    <li>Know the limits of straight-line distance</li>
</ul>

<h3>Proximity methods</h3>
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Nearest facility</div>
        <div style="padding:15px; font-size:14px;">Join attributes by nearest.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Multiple ring buffer</div>
        <div style="padding:15px; font-size:14px;">Zones at 500 m, 1 km and 2 km.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">Distance matrix</div>
        <div style="padding:15px; font-size:14px;">Distances between points and neighbours.</div>
    </div>
</div>

<h3>Proximity tools</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Tool</th>
            <th style="padding:10px; text-align:left;">Result</th>
        </tr>
        <tr><td style="padding:10px;">Join Attributes by Nearest</td><td style="padding:10px;">Finds the closest feature and its distance</td></tr>
        <tr><td style="padding:10px;">Multiple Ring Buffer</td><td style="padding:10px;">Zones at set distances, e.g. 500 m, 1 km and 2 km</td></tr>
        <tr><td style="padding:10px;">Distance Matrix</td><td style="padding:10px;">Lists distances between points and their nearest neighbours</td></tr>
        <tr><td style="padding:10px;">Nearest Neighbour Analysis</td><td style="padding:10px;">Shows whether points are clustered or spread out</td></tr>
    </table>
</div>

<h3>A warning about distance</h3>
<ul>
    <li>Straight-line distance is not travel distance; use network analysis for roads.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Straight-line distance is not travel distance – use network analysis for roads.</p>
</div>