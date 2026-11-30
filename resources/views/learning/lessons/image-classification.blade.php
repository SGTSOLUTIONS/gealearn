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
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 30%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 8px; font-weight: bold;">Satellite Image</div>
        <div style="padding: 10px; background: #fff; flex: 1;">Pixel values (continuous data)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 20px; color: #FF9800;">&rarr;</div>
    <div style="width: 30%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 8px; font-weight: bold;">Classification</div>
        <div style="padding: 10px; background: #fff; flex: 1;">Sort pixels by spectral values</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 20px; color: #FF9800;">&rarr;</div>
    <div style="width: 30%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 8px; font-weight: bold;">Thematic Map</div>
        <div style="padding: 10px; background: #fff; flex: 1;">Water, Forest, Cropland, Urban, Bare soil</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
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