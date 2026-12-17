<p>
    Image classification assigns every pixel to a class, such as water, forest or urban, and produces a thematic map.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain image classification</li>
    <li>Name the main approaches</li>
    <li>Know typical input data</li>
    <li>Know how results are checked</li>
</ul>

<h3>Visual Guide: From Pixels to Thematic Map</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Satellite Image</div>
        <div class="gx-body">Pixel values (continuous data)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Classification</div>
        <div class="gx-body">Sort pixels by spectral values</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Thematic Map</div>
        <div class="gx-body">Water, Forest, Cropland, Urban, Bare soil</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Continuous &rarr; Categorical &rarr; Map &rarr;
</div>

<p>
    The diagram shows the transition from a raw satellite image to a thematic map. The classification process groups pixels with similar spectral values into land cover classes. Accuracy assessment with independent reference points and a confusion matrix is essential to verify the result.
</p>

<h3>Approaches and tools</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Item</th>
            <th style="padding:10px; text-align:left;">Detail</th>
        </tr>
        <tr><td style="padding:10px;">Approaches</td><td style="padding:10px;">Supervised, unsupervised, object-based (OBIA)</td></tr>
        <tr><td style="padding:10px;">Input data</td><td style="padding:10px;">Bands, indices such as NDVI, texture and elevation</td></tr>
        <tr><td style="padding:10px;">Tools</td><td style="padding:10px;">QGIS (Semi-Automatic Classification Plugin), Orfeo Toolbox, SAGA</td></tr>
        <tr><td style="padding:10px;">Accuracy</td><td style="padding:10px;">Independent reference points and a confusion matrix</td></tr>
    </table>
</div>

<h3>Pixel-based and object-based</h3>
<ul>
    <li>Pixel-based – labels each pixel on its own.</li>
    <li>Object-based (OBIA) – first groups pixels into segments, then classifies the segments.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Define a simple class list before you start; too many similar classes lowers accuracy.</p>
</div>