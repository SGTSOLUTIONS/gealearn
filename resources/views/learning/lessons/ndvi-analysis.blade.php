<p>
    NDVI (Normalized Difference Vegetation Index) measures how green and healthy vegetation is, using red and near-infrared light.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Understand the NDVI formula and what it measures</li>
    <li>Interpret NDVI values across different land covers</li>
    <li>Calculate NDVI in QGIS</li>
</ul>

<h3>Visual Guide: NDVI and Vegetation Health</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Healthy Leaf</div>
        <div class="gx-body">Absorbs red light, strongly reflects NIR</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">NDVI Formula</div>
        <div class="gx-body">(NIR - Red) / (NIR + Red)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Value Scale (-1 to +1)</div>
        <div class="gx-body">Water/cloud &lt;0, Bare soil ~0–0.1, Dense veg 0.6–0.9</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Leaf Optics &rarr; Calculation &rarr; Interpretation &rarr;
</div>

<p>
    The diagram shows why NDVI works: healthy leaves absorb red light and strongly reflect near-infrared. The index ranges from -1 to +1, where dense healthy vegetation is typically 0.6 to 0.9, and water or cloud is below 0. Always use surface-reflectance data for reliable NDVI values.
</p>

<h3>Which bands are used?</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Sensor</th>
            <th style="padding:10px; text-align:left;">NIR Band</th>
            <th style="padding:10px; text-align:left;">Red Band</th>
        </tr>
        <tr><td style="padding:10px;">Landsat 8/9</td><td style="padding:10px;">Band 5</td><td style="padding:10px;">Band 4</td></tr>
        <tr><td style="padding:10px;">Sentinel-2</td><td style="padding:10px;">Band 8</td><td style="padding:10px;">Band 4</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use surface-reflectance data for NDVI; raw digital numbers give unreliable values.</p>
</div>