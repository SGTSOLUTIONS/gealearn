<p>
    Photogrammetry is the science of taking measurements from photographs. By identifying the same physical point across multiple overlapping images taken from different angles, software can triangulate and calculate its precise 3D position. It is the core technology behind drone mapping and 3D city modeling.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand how photogrammetry derives 3D data from 2D photos</li>
    <li>Know the Structure from Motion (SfM) workflow</li>
    <li>Compare photogrammetry with LiDAR</li>
    <li>Identify the limitations of photo-based 3D modeling</li>
</ul>

<h3>Visual Guide: Structure from Motion (SfM)</h3>
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 18%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 8px; font-weight: bold;">1 Photos</div>
        <div style="padding: 10px; background: #fff; flex: 1;">Overlapping images from different positions</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 20px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 8px; font-weight: bold;">2 Align (SfM)</div>
        <div style="padding: 10px; background: #fff; flex: 1;">Find matching tie points across multiple photos</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 20px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 8px; font-weight: bold;">3 Dense Cloud</div>
        <div style="padding: 10px; background: #fff; flex: 1;">Calculate 3D positions of millions of points</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 20px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 8px; font-weight: bold;">4 Mesh / DSM</div>
        <div style="padding: 10px; background: #fff; flex: 1;">Build continuous 3D surface models</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 20px; color: #FF9800;">&rarr;</div>
    <div style="width: 18%; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 8px; font-weight: bold;">5 Orthomosaic</div>
        <div style="padding: 10px; background: #fff; flex: 1;">Final 2D map product, corrected for perspective</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Capture &rarr; Match &rarr; Triangulate &rarr; Model &rarr; Map &rarr;
</div>

<p>
    The diagram shows the photogrammetry workflow. Software finds matching points in several photos and triangulates their 3D positions using Structure from Motion (SfM). Photogrammetry is much cheaper than LiDAR but has a major limitation: it relies on visual features. It cannot see through dense vegetation, and matching fails on featureless surfaces like calm water, snow, or uniform sand. Blurry photos also ruin the alignment process.
</p>

<h3>Photogrammetry vs. LiDAR</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Feature</th>
            <th style="padding:10px; text-align:left;">Photogrammetry</th>
            <th style="padding:10px; text-align:left;">LiDAR</th>
        </tr>
        <tr><td style="padding:10px;">Sensor</td><td style="padding:10px;">Passive camera (uses sunlight)</td><td style="padding:10px;">Active laser</td></tr>
        <tr><td style="padding:10px;">Vegetation</td><td style="padding:10px;">Cannot see through canopy</td><td style="padding:10px;">Can reach the ground through gaps</td></tr>
        <tr><td style="padding:10px;">Lighting</td><td style="padding:10px;">Requires good, even sunlight</td><td style="padding:10px;">Works day or night</td></tr>
        <tr><td style="padding:10px;">Cost</td><td style="padding:10px;">Low (just a camera)</td><td style="padding:10px;">High (specialized hardware)</td></tr>
    </table>
</div>

<h3>Common software</h3>
<ul>
    <li><strong>Agisoft Metashape:</strong> Industry standard, highly accurate, paid.</li>
    <li><strong>Pix4D:</strong> Professional mapping software, paid.</li>
    <li><strong>OpenDroneMap (WebODM):</strong> Free, open-source alternative.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Avoid featureless surfaces (water, snow, uniform sand) and blurry photos; matching fails there. Ensure at least 75% forward overlap when flying the drone.</p>
</div>