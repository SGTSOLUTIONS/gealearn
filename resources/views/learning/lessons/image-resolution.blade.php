<?php
// Topic 6.5: Image Resolution
$topic_6_5 = <<<'HTML'
<p>
    Resolution describes how much detail an image holds. Remote sensing uses four kinds: spatial, spectral, temporal and radiometric.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Name the four kinds of resolution</li>
    <li>Compare lower and higher values</li>
    <li>Understand the trade-offs</li>
    <li>Choose a resolution for a task</li>
</ul>

<h3>Visual Guide: The Four Pillars of Image Resolution</h3>
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 23%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Spatial</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Size of one pixel on the ground (e.g., 10 m vs 30 m)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="width: 23%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Spectral</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Number and width of wavelength bands recorded</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="width: 23%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Temporal</div>
        <div style="padding: 6px; background: #fff; flex: 1;">How frequently a satellite revisits the same location</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">+</div>
    <div style="width: 23%; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Radiometric</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Bit depth &amp; brightness sensitivity per pixel (8-bit, 12-bit)</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Sensor Trade-Off Rule: Higher Spatial Detail = Smaller Swath &amp; Longer Revisit Time &rarr;
</div>

<div style="display: flex; justify-content: space-around; margin-bottom: 20px; font-size: 11px; text-align: center;">
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">2-bit = 4 Levels</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">8-bit = 256 Levels</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">12-bit = 4,096 Levels</div>
    <div style="border: 1px solid #ccc; padding: 5px 10px; border-radius: 4px; background: #f9f9f9;">Sentinel-2: 10 m / 5 days</div>
</div>

<h3>Lower and higher examples</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Resolution</th>
            <th style="padding:10px; text-align:left;">Lower</th>
            <th style="padding:10px; text-align:left;">Higher</th>
        </tr>
        <tr><td style="padding:10px;">Spatial</td><td style="padding:10px;">30 m pixels</td><td style="padding:10px;">10 m pixels</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Spectral</td><td style="padding:10px;">Few wide bands</td><td style="padding:10px;">Many narrow bands</td></tr>
        <tr><td style="padding:10px;">Temporal</td><td style="padding:10px;">Every 16 days</td><td style="padding:10px;">Every 5 days</td></tr>
        <tr style="background:#f9fbfd;"><td style="padding:10px;">Radiometric</td><td style="padding:10px;">2-bit: 4 levels</td><td style="padding:10px;">8-bit: 256 levels</td></tr>
    </table>
</div>

<h3>Choosing a resolution</h3>
<ul>
    <li>Radiometric &ndash; 8-bit gives 256 levels and 12-bit gives 4,096.</li>
    <li>Examples &ndash; 10 m pixels for the Sentinel-2 visible bands; a revisit of about 5 days.</li>
    <li>Trade-off &ndash; all four rarely peak together: high spatial detail usually means a smaller area and fewer revisits.</li>
    <li>Match the resolution to the smallest feature and the fastest change you need to see.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> A feature must be several pixels wide to be identified reliably, so choose a pixel size well below the feature size.</p>
</div>
HTML;

echo $topic_6_5;
?>