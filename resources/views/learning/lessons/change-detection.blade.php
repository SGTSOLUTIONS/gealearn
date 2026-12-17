<p>
    Change detection compares images of the same place from different dates to find what has changed.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Explain change detection</li>
    <li>Name the main methods</li>
    <li>Know what must match between dates</li>
    <li>Report changes</li>
</ul>

<h3>Visual Guide: Change Detection Methods</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">Image Differencing</div>
        <div class="gx-body">Subtract pixel values between dates</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">Post-Classification</div>
        <div class="gx-body">Classify each date, then compare maps</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">Index Differencing</div>
        <div class="gx-body">Compare NDVI or other indices over time</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">Change Matrix</div>
        <div class="gx-body">Report from-to changes and area</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Pixel Math &rarr; Map Comparison &rarr; Index Trend &rarr; Reporting &rarr;
</div>

<p>
    The diagram shows the main change detection methods. Post-classification comparison classifies each date separately and then compares the maps. Image differencing subtracts pixel values. Clouds, shadows, seasonal growth, and misaligned images can be mistaken for real change, so check alignment first.
</p>

<h3>Methods</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Method</th>
            <th style="padding:10px; text-align:left;">Idea</th>
        </tr>
        <tr><td style="padding:10px;">Image differencing</td><td style="padding:10px;">Subtract one date from the other</td></tr>
        <tr><td style="padding:10px;">Post-classification comparison</td><td style="padding:10px;">Classify each date, then compare the maps for from-to changes</td></tr>
        <tr><td style="padding:10px;">Index differencing (NDVI)</td><td style="padding:10px;">Subtract the NDVI of the two dates</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> A co-registration error of even one pixel creates false change along edges; check alignment first.</p>
</div>