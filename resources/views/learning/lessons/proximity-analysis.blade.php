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
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Nearest facility</div>
        <div class="gx-body">Join attributes by nearest.</div>
    </div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Multiple ring buffer</div>
        <div class="gx-body">Zones at 500 m, 1 km and 2 km.</div>
    </div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Distance matrix</div>
        <div class="gx-body">Distances between points and neighbours.</div>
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