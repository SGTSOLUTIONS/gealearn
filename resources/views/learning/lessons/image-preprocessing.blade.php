<p>
    Preprocessing corrects raw imagery so that pixel values and positions are reliable before analysis.
</p>

<h3>Learning goals</h3>
<ul>
    <li>List the preprocessing steps</li>
    <li>Explain radiometric and atmospheric correction</li>
    <li>Explain geometric correction</li>
    <li>Know when Level-2 data saves work</li>
</ul>

<h3>Visual Guide: Preprocessing Pipeline</h3>
<div class="gx-flow">
    <div class="gx-card gx-c1">
        <div class="gx-head">1 Raw</div>
        <div class="gx-body">Digital numbers (DN)</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c2">
        <div class="gx-head">2 Radiometric</div>
        <div class="gx-body">DN to reflectance</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c3">
        <div class="gx-head">3 Atmospheric</div>
        <div class="gx-body">Remove haze, scattering</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c4">
        <div class="gx-head">4 Geometric</div>
        <div class="gx-body">Align, orthorectify</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c5">
        <div class="gx-head">5 Cloud Mask</div>
        <div class="gx-body">Hide clouds and shadows</div>
    </div>
    <div class="gx-arrow">&rarr;</div>
    <div class="gx-card gx-c1">
        <div class="gx-head">6 Mosaic</div>
        <div class="gx-body">Join scenes, clip to area</div>
    </div>
</div>

<div class="gx-caption">
    &larr; Raw Data &rarr; Value Correction &rarr; Position Correction &rarr; Final Product &rarr;
</div>

<p>
    The diagram shows the six steps of preprocessing. Raw images contain sensor errors, haze, position shifts and clouds that lead to wrong results.
</p>

<h3>Level-2 products</h3>
<ul>
    <li>Level-2 products such as Sentinel-2 L2A and Landsat Collection 2 Level 2 already include steps 2 to 4 (radiometric, atmospheric and geometric), so they are ready to use.</li>
</ul>

<h3>What each correction does</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Correction</th>
            <th style="padding:10px; text-align:left;">What it does</th>
        </tr>
        <tr><td style="padding:10px;">Radiometric</td><td style="padding:10px;">Converts raw digital numbers (DN) to radiance or reflectance</td></tr>
        <tr><td style="padding:10px;">Atmospheric</td><td style="padding:10px;">Removes haze and scattering to get surface reflectance (e.g. Sen2Cor, DOS)</td></tr>
        <tr><td style="padding:10px;">Geometric</td><td style="padding:10px;">Fixes position errors using control points and a DEM (orthorectification)</td></tr>
        <tr><td style="padding:10px;">Cloud mask and mosaic</td><td style="padding:10px;">Hides clouds and shadows; joins several scenes into one image</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Download surface-reflectance (Level-2) products when they are available; it saves time and removes most atmospheric effects.</p>
</div>