<p>
    Network analysis finds routes and reachable areas along connected lines such as roads.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Describe a network of edges and nodes</li>
    <li>Find a shortest path</li>
    <li>Create a service area</li>
    <li>Fix a network with no route</li>
</ul>

<h3>Network ideas</h3>
<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:15px; margin:20px 0;">
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#282A35; color:white; padding:10px; font-weight:bold;">Network</div>
        <div style="padding:15px; font-size:14px;">Lines (edges) joined at nodes. The lines must connect properly.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#04AA6D; color:white; padding:10px; font-weight:bold;">Shortest path</div>
        <div style="padding:15px; font-size:14px;">The lowest-cost route between two points. Cost is distance or time.</div>
    </div>
    <div style="border:1px solid #cbd5e1; border-radius:8px; overflow:hidden; background:#fff; text-align:center;">
        <div style="background:#2196F3; color:white; padding:10px; font-weight:bold;">Service area</div>
        <div style="padding:15px; font-size:14px;">Everything reachable within a distance or time limit.</div>
    </div>
</div>

<h3>Example shortest path</h3>
<ul>
    <li>Edge numbers = cost (km)</li>
    <li>Shortest path A to F = 13 km</li>
    <li>Route: A - C - B - D - E - F</li>
</ul>

<h3>Settings that matter</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Setting</th>
            <th style="padding:10px; text-align:left;">Meaning</th>
        </tr>
        <tr><td style="padding:10px;">Strategy</td><td style="padding:10px;">Shortest or fastest</td></tr>
        <tr><td style="padding:10px;">One-way field</td><td style="padding:10px;">Marks roads that can be used in one direction only</td></tr>
        <tr><td style="padding:10px;">Speed field</td><td style="padding:10px;">Gives travel speed for time-based costs</td></tr>
        <tr><td style="padding:10px;">Tools</td><td style="padding:10px;">Processing Toolbox &gt; Network analysis</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> No route found? Look for a gap or dangle in the road layer (Module 4 topology).</p>
</div>