<p>
    Land use and land cover (LULC) mapping classifies the Earth's surface into categories such as forest, cropland, water and built-up land.
</p>

<h3>Learning goals</h3>
<ul>
    <li>Tell land cover from land use</li>
    <li>Know classification schemes</li>
    <li>Follow the mapping steps</li>
    <li>Report the results</li>
</ul>

<h3>Visual Guide: Land Cover vs. Land Use</h3>
<div style="display: flex; justify-content: space-between; align-items: stretch; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="width: 45%; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #282A35; color: #fff; padding: 8px; font-weight: bold;">Land Cover</div>
        <div style="padding: 10px; background: #fff; flex: 1;">What physically covers the ground: trees, grass, water, concrete, bare soil.</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 20px; color: #FF9800;">&rarr;</div>
    <div style="width: 45%; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #04AA6D; color: #fff; padding: 8px; font-weight: bold;">Land Use</div>
        <div style="padding: 10px; background: #fff; flex: 1;">How people use the land: farming, housing, industry, recreation.</div>
    </div>
</div>

<div style="text-align: center; font-size: 11px; color: #d9534f; margin-bottom: 20px;">
    &larr; Physical &rarr; Human Activity &rarr;
</div>

<p>
    The diagram shows the distinction between land cover and land use. Land cover is the physical material on the ground, while land use describes how people utilize that land. Ready-made datasets like ESA WorldCover and CORINE are useful for comparison.
</p>

<h3>LULC mapping steps</h3>
<div style="border-radius:8px; overflow:hidden; margin:15px 0;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <tr style="background:#eef3f8;">
            <th style="padding:10px; text-align:left;">Step</th>
            <th style="padding:10px; text-align:left;">Action</th>
        </tr>
        <tr><td style="padding:10px;">1</td><td style="padding:10px;">Choose a classification scheme (Anderson levels, CORINE or ESA WorldCover)</td></tr>
        <tr><td style="padding:10px;">2</td><td style="padding:10px;">Preprocess: correct, mask clouds, clip</td></tr>
        <tr><td style="padding:10px;">3</td><td style="padding:10px;">Collect samples</td></tr>
        <tr><td style="padding:10px;">4</td><td style="padding:10px;">Classify</td></tr>
        <tr><td style="padding:10px;">5</td><td style="padding:10px;">Assess accuracy and make the map</td></tr>
    </table>
</div>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Use images from different seasons: crops and forests may look alike in one season but different in another.</p>
</div>