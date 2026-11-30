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
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 22%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">Image Differencing</div>
        <div style="padding: 8px; background: #fff; flex: 1;">Subtract pixel values between dates</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">Post-Classification</div>
        <div style="padding: 8px; background: #fff; flex: 1;">Classify each date, then compare maps</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">Index Differencing</div>
        <div style="padding: 8px; background: #fff; flex: 1;">Compare NDVI or other indices over time</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 22%; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">Change Matrix</div>
        <div style="padding: 8px; background: #fff; flex: 1;">Report from-to changes and area</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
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