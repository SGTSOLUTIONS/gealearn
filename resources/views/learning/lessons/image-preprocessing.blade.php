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
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 14%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 6px; font-weight: bold;">1 Raw</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Digital numbers (DN)</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 14%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 6px; font-weight: bold;">2 Radiometric</div>
        <div style="padding: 6px; background: #fff; flex: 1;">DN to reflectance</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 14%; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2196F3; color: #fff; padding: 6px; font-weight: bold;">3 Atmospheric</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Remove haze, scattering</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 14%; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #9C27B0; color: #fff; padding: 6px; font-weight: bold;">4 Geometric</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Align, orthorectify</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 14%; border: 2px solid #FF9800; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #FF9800; color: #fff; padding: 6px; font-weight: bold;">5 Cloud Mask</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Hide clouds and shadows</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="width: 14%; border: 2px solid #e91e63; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #e91e63; color: #fff; padding: 6px; font-weight: bold;">6 Mosaic</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Join scenes, clip to area</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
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